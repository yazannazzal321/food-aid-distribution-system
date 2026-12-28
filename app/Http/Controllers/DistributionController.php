<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\DistributionCycle;
use App\Models\DistributionSelection;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionController extends Controller
{
    // إنشاء عمليات التوزيع من قائمة المستفيدين المعتمدة
    public function createFromApprovedSelection(
        DistributionCycle $distributionCycle
    ) {
        DB::transaction(function () use ($distributionCycle) {

            // قفل الدورة أولاً
            $cycle = DistributionCycle::whereKey($distributionCycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($cycle->status, ['draft', 'active'], true)) {
                throw ValidationException::withMessages([
                    'distribution' => 'لا يمكن تنفيذ التوزيع في حالة الدورة الحالية.',
                ]);
            }

            $selection = DistributionSelection::where(
                'cycle_id',
                $cycle->id
            )
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (!$selection || $selection->status !== 'approved') {
                throw ValidationException::withMessages([
                    'distribution' => 'يجب اعتماد قائمة المستفيدين أولاً.',
                ]);
            }

            if ($selection->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'distribution' => 'قائمة المستفيدين فارغة.',
                ]);
            }

            if ($selection->items->contains('needs_review', true)) {
                throw ValidationException::withMessages([
                    'distribution' => 'توجد عائلات تحتاج إلى مراجعة بياناتها قبل التوزيع.',
                ]);
            }

            if ($selection->items->count() > $cycle->allocated_packages) {
                throw ValidationException::withMessages([
                    'distribution' => 'عدد المستفيدين يتجاوز عدد الطرود المخصصة.',
                ]);
            }

            // منع إنشاء عمليات مكررة للعائلات التي لديها عملية معلقة أو استلام
            foreach ($selection->items as $item) {

                $exists = Distribution::where('cycle_id', $cycle->id)
                    ->where('family_id', $item->family_id)
                    ->whereIn('status', ['pending', 'received'])
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'distribution' => 'توجد عملية توزيع مسجلة مسبقاً لإحدى العائلات.',
                    ]);
                }
            }

            // التأكد من أن العدد الإجمالي لا يتجاوز التخصيص
            $existingActiveCount = $cycle->distributions()
                ->whereIn('status', ['pending', 'received'])
                ->count();

            $newCount = $selection->items->count();

            if (($existingActiveCount + $newCount) > $cycle->allocated_packages) {
                throw ValidationException::withMessages([
                    'distribution' => 'عدد عمليات التوزيع الحالية والجديدة يتجاوز عدد الطرود المخصصة.',
                ]);
            }

            // إنشاء العمليات دون خصم المخزون
            foreach ($selection->items as $item) {

                $distribution = Distribution::create([
                    'cycle_id' => $cycle->id,
                    'family_id' => $item->family_id,
                    'package_id' => $cycle->package_id,
                    'distribution_date' => now()->toDateString(),
                    'status' => 'pending',
                    'notes' => 'تم إنشاء العملية من قائمة المستفيدين المعتمدة.',
                ]);

                $distribution->history()->create([
                    'action' => 'created',
                    'action_by' => Auth::id(),
                    'notes' => 'تم إنشاء عملية التوزيع من القائمة المعتمدة.',
                ]);
            }

            $cycle->update([
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('distribution-cycles.show', $distributionCycle->id)
            ->with('success', 'تم إنشاء عمليات التوزيع بنجاح. لم يتم خصم المخزون بعد.');
    }

    // تسجيل استلام الطرد من العائلة
    public function receive(Distribution $distribution)
    {
        DB::transaction(function () use ($distribution) {

            // معرفة الدورة المرتبطة بالعملية
            $cycleId = Distribution::whereKey($distribution->id)
                ->value('cycle_id');

            if (!$cycleId) {
                throw ValidationException::withMessages([
                    'distribution' => 'عملية التوزيع غير مرتبطة بدورة توزيع.',
                ]);
            }

            // قفل الدورة أولاً لتوحيد ترتيب الأقفال
            $cycle = DistributionCycle::whereKey($cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            // ثم قفل عملية التوزيع
            $lockedDistribution = Distribution::whereKey($distribution->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedDistribution->cycle_id !== (int) $cycle->id) {
                throw ValidationException::withMessages([
                    'distribution' => 'تغير ارتباط عملية التوزيع بالدورة.',
                ]);
            }

            if ($lockedDistribution->status !== 'pending') {
                throw ValidationException::withMessages([
                    'distribution' => 'هذه العملية ليست معلقة أو تم تسجيل استلامها مسبقاً.',
                ]);
            }

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'distribution' => 'الدورة غير نشطة حالياً، ولا يمكن تسجيل الاستلام.',
                ]);
            }

            // منع تجاوز عدد الطرود المخصصة
            $receivedCount = $cycle->distributions()
                ->where('status', 'received')
                ->count();

            if ($receivedCount >= (int) $cycle->allocated_packages) {
                throw ValidationException::withMessages([
                    'distribution' => 'تم الوصول إلى العدد المخصص للدورة، ولا يمكن تسجيل استلام إضافي.',
                ]);
            }

            // التأكد من عدم وجود استلام سابق للعائلة في الدورة نفسها
            $alreadyReceived = Distribution::where('cycle_id', $cycle->id)
                ->where('family_id', $lockedDistribution->family_id)
                ->where('status', 'received')
                ->where('id', '!=', $lockedDistribution->id)
                ->exists();

            if ($alreadyReceived) {
                throw ValidationException::withMessages([
                    'distribution' => 'العائلة استلمت طرداً بالفعل في هذه الدورة.',
                ]);
            }

            // قفل سجل مخزون الطرود الجاهزة
            $inventoryItem = InventoryItem::where(
                'aid_package_id',
                $lockedDistribution->package_id
            )
                ->where('item_type', 'ready_package')
                ->lockForUpdate()
                ->first();

            if (!$inventoryItem) {
                throw ValidationException::withMessages([
                    'inventory' => 'لا يوجد سجل مخزون للطرود الجاهزة.',
                ]);
            }

            if ((float) $inventoryItem->quantity < 1) {
                throw ValidationException::withMessages([
                    'inventory' => 'لا توجد طرود جاهزة كافية لتسجيل الاستلام.',
                ]);
            }

            // خصم طرد واحد من المخزون
            $inventoryItem->decrement('quantity', 1);

            // تحديث حالة عملية التوزيع
            $lockedDistribution->update([
                'status' => 'received',
                'received_by' => Auth::id(),
            ]);

            // تسجيل حركة المخزون
            InventoryTransaction::create([
                'inventory_item_id' => $inventoryItem->id,
                'transaction_type' => 'distribution',
                'quantity' => 1,
                'donor_name' => null,
                'received_date' => now()->toDateString(),
                'reference_id' => $lockedDistribution->id,
                'notes' => 'تسليم طرد للعائلة رقم ' . $lockedDistribution->family_id,
            ]);

            // تسجيل تاريخ عملية التوزيع
            $lockedDistribution->history()->create([
                'action' => 'received',
                'action_by' => Auth::id(),
                'notes' => 'تم تسجيل استلام الطرد وخصمه من المخزون.',
            ]);
        });

        return back()->with(
            'success',
            'تم تسجيل استلام الطرد وتحديث المخزون بنجاح.'
        );
    }
}
