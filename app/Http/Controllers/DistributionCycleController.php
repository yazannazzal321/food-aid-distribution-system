<?php

namespace App\Http\Controllers;

use App\Models\DistributionCycle;
use App\Models\AidPackage;
use App\Models\InventoryItem;
use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionCycleController extends Controller
{
    // عرض جميع دورات التوزيع
    public function index()
    {
        $cycles = DistributionCycle::with([
            'package',
        ])
            ->withCount('distributions')
            ->orderBy('id', 'desc')
            ->get();

        return view('distribution_cycles.index', compact('cycles'));
    }

    // عرض صفحة إنشاء دورة جديدة
    public function create()
    {
        $packages = AidPackage::whereHas('inventoryItems', function ($query) {
            $query->where('item_type', 'ready_package');
        })
            ->with(['inventoryItems' => function ($query) {
                $query->where('item_type', 'ready_package');
            }])
            ->orderBy('package_name')
            ->get();

        return view('distribution_cycles.create', compact('packages'));
    }

    // حفظ دورة توزيع جديدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cycle_name' => [
                'required',
                'string',
                'max:150',
            ],

            'package_id' => [
                'required',
                'integer',
                'exists:aid_packages,id',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'allocated_packages' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $inventoryItem = InventoryItem::where(
            'aid_package_id',
            $validated['package_id']
        )
            ->where('item_type', 'ready_package')
            ->first();

        if (!$inventoryItem) {
            return back()
                ->withInput()
                ->withErrors([
                    'package_id' => 'لا يوجد مخزون جاهز مرتبط بالطرد المحدد.',
                ]);
        }

        if ($validated['allocated_packages'] > $inventoryItem->quantity) {
            return back()
                ->withInput()
                ->withErrors([
                    'allocated_packages' => 'الكمية المطلوبة أكبر من المخزون المتوفر. المتوفر حاليًا: '
                        . number_format($inventoryItem->quantity, 2)
                        . ' ' . $inventoryItem->unit,
                ]);
        }

        $validated['status'] = 'draft';

        DistributionCycle::create($validated);

        return redirect()
            ->route('distribution-cycles.index')
            ->with('success', 'تم إنشاء دورة التوزيع بنجاح.');
    }

    // عرض تفاصيل دورة توزيع
    public function show(DistributionCycle $distributionCycle)
    {
        $distributionCycle->load([
            'package',
            'distributions.family',
            'distributions.package',
        ]);

        return view('distribution_cycles.show', compact('distributionCycle'));
    }

    // عرض صفحة تعديل دورة
    public function edit(DistributionCycle $distributionCycle)
    {
        if ($distributionCycle->status !== 'draft') {
            return redirect()
                ->route('distribution-cycles.index')
                ->with('error', 'يمكن تعديل الدورات الموجودة في حالة مسودة فقط.');
        }

        $packages = AidPackage::whereHas('inventoryItems', function ($query) {
            $query->where('item_type', 'ready_package');
        })
            ->with(['inventoryItems' => function ($query) {
                $query->where('item_type', 'ready_package');
            }])
            ->orderBy('package_name')
            ->get();

        return view('distribution_cycles.edit', compact(
            'distributionCycle',
            'packages'
        ));
    }

    // تحديث دورة توزيع
    public function update(Request $request, DistributionCycle $distributionCycle)
    {
        if ($distributionCycle->status !== 'draft') {
            return redirect()
                ->route('distribution-cycles.index')
                ->with('error', 'لا يمكن تعديل دورة توزيع بدأت أو اكتملت.');
        }

        $validated = $request->validate([
            'cycle_name' => [
                'required',
                'string',
                'max:150',
            ],

            'package_id' => [
                'required',
                'integer',
                'exists:aid_packages,id',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'allocated_packages' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $inventoryItem = InventoryItem::where(
            'aid_package_id',
            $validated['package_id']
        )
            ->where('item_type', 'ready_package')
            ->first();

        if (!$inventoryItem) {
            return back()
                ->withInput()
                ->withErrors([
                    'package_id' => 'لا يوجد مخزون جاهز مرتبط بالطرد المحدد.',
                ]);
        }

        if ($validated['allocated_packages'] > $inventoryItem->quantity) {
            return back()
                ->withInput()
                ->withErrors([
                    'allocated_packages' => 'الكمية المطلوبة أكبر من المخزون المتوفر. المتوفر حاليًا: '
                        . number_format($inventoryItem->quantity, 2)
                        . ' ' . $inventoryItem->unit,
                ]);
        }

        $distributionCycle->update($validated);

        return redirect()
            ->route('distribution-cycles.index')
            ->with('success', 'تم تحديث دورة التوزيع بنجاح.');
    }

    // إكمال دورة التوزيع
    public function complete(DistributionCycle $distributionCycle)
    {
        DB::transaction(function () use ($distributionCycle) {

            // قفل الدورة أولاً
            $cycle = DistributionCycle::whereKey($distributionCycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'cycle' => 'يمكن إكمال الدورة النشطة فقط.',
                ]);
            }

            // قفل عمليات التوزيع المرتبطة بالدورة
            $distributions = Distribution::where('cycle_id', $cycle->id)
                ->lockForUpdate()
                ->get();

            // منع الإكمال إذا توجد عمليات معلقة
            if ($distributions->contains('status', 'pending')) {
                throw ValidationException::withMessages([
                    'cycle' => 'لا يمكن إكمال الدورة لوجود عمليات توزيع لم يتم استلامها أو إلغاؤها.',
                ]);
            }

            // التأكد من عدم وجود حالات غير معروفة
            if ($distributions->contains(function ($distribution) {
                return !in_array(
                    $distribution->status,
                    ['received', 'cancelled'],
                    true
                );
            })) {
                throw ValidationException::withMessages([
                    'cycle' => 'توجد عمليات توزيع بحالات غير صالحة، يرجى مراجعتها.',
                ]);
            }

            $cycle->update([
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('distribution-cycles.show', $distributionCycle->id)
            ->with('success', 'تم إكمال دورة التوزيع بنجاح.');
    }

    // إلغاء دورة التوزيع
    public function cancel(DistributionCycle $distributionCycle)
    {
        DB::transaction(function () use ($distributionCycle) {

            // قفل الدورة أولاً
            $cycle = DistributionCycle::whereKey($distributionCycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($cycle->status, ['draft', 'active'], true)) {
                throw ValidationException::withMessages([
                    'cycle' => 'لا يمكن إلغاء دورة مكتملة أو ملغاة مسبقاً.',
                ]);
            }

            // قفل جميع العمليات المرتبطة بالدورة
            $pendingDistributions = Distribution::where('cycle_id', $cycle->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            // إلغاء العمليات المعلقة مع الاحتفاظ بالسجلات
            foreach ($pendingDistributions as $distribution) {

                $distribution->update([
                    'status' => 'cancelled',
                ]);

                $distribution->history()->create([
                    'action' => 'distribution_cancelled',
                    'action_by' => Auth::id(),
                    'notes' => 'تم إلغاء عملية التوزيع تلقائياً بسبب إلغاء دورة التوزيع رقم '
                        . $cycle->id . '.',
                ]);
            }

            // تغيير حالة الدورة
            $cycle->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('distribution-cycles.show', $distributionCycle->id)
            ->with('success', 'تم إلغاء دورة التوزيع والعمليات المعلقة المرتبطة بها. تم الاحتفاظ بجميع عمليات الاستلام السابقة.');
    }

    // حذف دورة توزيع
    public function destroy(DistributionCycle $distributionCycle)
    {
        if ($distributionCycle->distributions()->exists()) {
            return redirect()
                ->route('distribution-cycles.index')
                ->with('error', 'لا يمكن حذف دورة مرتبطة بعمليات توزيع.');
        }

        $distributionCycle->delete();

        return redirect()
            ->route('distribution-cycles.index')
            ->with('success', 'تم حذف دورة التوزيع بنجاح.');
    }
}
