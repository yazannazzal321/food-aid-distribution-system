<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyDataReport;
use App\Models\FamilyDataReportLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FamilyDataReportController extends Controller
{
    /**
     * عرض جميع البلاغات.
     */
    public function index(Request $request)
    {
        $query = FamilyDataReport::with([
            'family',
            'member',
            'user',
            'reviewer',
        ]);

        // البحث برقم البلاغ أو اسم المواطن أو رقم العائلة
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('national_id', 'like', "%{$search}%");
                    })
                    ->orWhereHas('family', function ($familyQuery) use ($search) {
                        $familyQuery->where('family_number', 'like', "%{$search}%")
                            ->orWhere('head_of_family', 'like', "%{$search}%");
                    });
            });
        }

        // فلترة حسب حالة البلاغ
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => FamilyDataReport::count(),
            'pending' => FamilyDataReport::where('status', 'pending')->count(),
            'in_review' => FamilyDataReport::where('status', 'in_review')->count(),
            'needs_info' => FamilyDataReport::where('status', 'needs_info')->count(),
            'approved' => FamilyDataReport::where('status', 'approved')->count(),
            'rejected' => FamilyDataReport::where('status', 'rejected')->count(),
            'completed' => FamilyDataReport::where('status', 'completed')->count(),
        ];

        return view('admin.family-data-reports.index', compact(
            'reports',
            'statistics'
        ));
    }

    /**
     * عرض تفاصيل البلاغ.
     */
    public function show(FamilyDataReport $report)
    {
        $report->load([
            'family',
            'member',
            'user',
            'reviewer',
            'logs.actionUser',
        ]);

        return view('admin.family-data-reports.show', compact('report'));
    }

    /**
     * تحديث حالة البلاغ وإضافة رد الإدارة.
     */
    public function update(Request $request, FamilyDataReport $report)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'in_review',
                    'needs_info',
                    'approved',
                    'rejected',
                    'completed',
                ]),
            ],

            'admin_response' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'status.required' => 'يرجى تحديد حالة البلاغ.',
            'status.in' => 'حالة البلاغ المحددة غير صحيحة.',
            'admin_response.max' => 'رد الإدارة طويل جدًا.',
        ]);

        // منع تغيير حالة بلاغ تم تنفيذ تصحيحه بالفعل
        if (
            $report->status === 'completed' &&
            $report->logs()->where('action_type', 'correction')->exists()
        ) {
            throw ValidationException::withMessages([
                'status' => 'تم تنفيذ تصحيح هذا البلاغ مسبقاً.',
            ]);
        }

        $report->status = $validated['status'];
        $report->admin_response = $validated['admin_response'] ?? null;
        $report->reviewed_by = $request->user()->id;
        $report->reviewed_at = now();

        $report->save();

        return redirect()
            ->route('admin.family-data-reports.show', $report)
            ->with('success', 'تم تحديث البلاغ بنجاح.');
    }

    /**
     * تنفيذ التصحيح المعتمد وتسجيل القيمة القديمة والجديدة.
     */
    public function applyCorrection(Request $request, FamilyDataReport $report)
    {
        $validated = $request->validate([
            'final_value' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'final_value.required' => 'يرجى إدخال القيمة النهائية المعتمدة.',
            'final_value.string' => 'القيمة المعتمدة غير صحيحة.',
            'final_value.max' => 'القيمة المعتمدة طويلة جداً.',
        ]);

        DB::transaction(function () use ($request, $report, $validated) {

            // قفل البلاغ أثناء تنفيذ العملية
            $report = FamilyDataReport::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            // يجب أن يكون البلاغ مقبولاً
            if ($report->status !== 'approved') {
                throw ValidationException::withMessages([
                    'correction' => 'يجب اعتماد البلاغ أولاً قبل تنفيذ التصحيح.',
                ]);
            }

            // منع تنفيذ التصحيح أكثر من مرة
            if ($report->logs()->where('action_type', 'correction')->exists()) {
                throw ValidationException::withMessages([
                    'correction' => 'تم تنفيذ تصحيح هذا البلاغ مسبقاً.',
                ]);
            }

            $field = $report->field_name;
            $newValue = trim($validated['final_value']);
            $oldValue = null;

            /*
             * تصحيح بيانات الفرد.
             */
            $memberFields = [
                'national_id',
                'full_name',
                'birth_date',
                'relationship',
            ];

            if (in_array($field, $memberFields, true)) {

                if (!$report->member_id) {
                    throw ValidationException::withMessages([
                        'correction' => 'هذا البلاغ لا يحتوي على فرد محدد.',
                    ]);
                }

                $member = $report->family
                    ->members()
                    ->whereKey($report->member_id)
                    ->lockForUpdate()
                    ->first();

                if (!$member) {
                    throw ValidationException::withMessages([
                        'correction' => 'الفرد المحدد غير تابع للعائلة صاحبة البلاغ.',
                    ]);
                }

                $rules = match ($field) {
                    'national_id' => [
                        'required',
                        'string',
                        'max:20',
                        Rule::unique('family_members', 'national_id')
                            ->ignore($member->id),
                    ],

                    'full_name' => [
                        'required',
                        'string',
                        'max:150',
                    ],

                    'birth_date' => [
                        'required',
                        'date',
                        'before_or_equal:today',
                    ],

                    'relationship' => [
                        'required',
                        'string',
                        'max:50',
                    ],
                };

                $finalValidated = validator(
                    ['new_value' => $newValue],
                    ['new_value' => $rules],
                    [
                        'new_value.required' => 'القيمة الجديدة مطلوبة.',
                        'new_value.date' => 'تاريخ الميلاد غير صحيح.',
                        'new_value.before_or_equal' => 'تاريخ الميلاد لا يمكن أن يكون في المستقبل.',
                        'new_value.unique' => 'رقم الهوية مستخدم بالفعل لفرد آخر.',
                    ]
                )->validate();

                $newValue = $finalValidated['new_value'];

                $oldValue = $member->{$field};

                if ($field === 'birth_date' && $oldValue) {
                    $oldValue = $oldValue->format('Y-m-d');
                }

                $member->{$field} = $newValue;
                $member->save();
            }

            /*
             * تصحيح عنوان العائلة.
             */ elseif ($field === 'address') {

                $family = $report->family()
                    ->lockForUpdate()
                    ->first();

                if (!$family) {
                    throw ValidationException::withMessages([
                        'correction' => 'العائلة المرتبطة بالبلاغ غير موجودة.',
                    ]);
                }

                $finalValidated = validator(
                    ['new_value' => $newValue],
                    [
                        'new_value' => [
                            'required',
                            'string',
                            'max:255',
                        ],
                    ]
                )->validate();

                $newValue = $finalValidated['new_value'];
                $oldValue = $family->address;

                $family->address = $newValue;
                $family->save();
            }

            /*
             * عدد أفراد الأسرة يحتاج معالجة خاصة.
             */ elseif ($field === 'members_count') {
                throw ValidationException::withMessages([
                    'correction' => 'تصحيح عدد أفراد الأسرة يحتاج مراجعة سجلات الأفراد أولاً، ولا يمكن تنفيذه تلقائياً حالياً.',
                ]);
            }

            /*
             * الأخطاء الأخرى لا تنفذ تلقائياً.
             */ else {
                throw ValidationException::withMessages([
                    'correction' => 'هذا النوع من البلاغات يحتاج مراجعة يدوية ولا يمكن تصحيحه تلقائياً.',
                ]);
            }

            // لا ننشئ سجلاً إذا لم تتغير القيمة
            if ((string) $oldValue === (string) $newValue) {
                throw ValidationException::withMessages([
                    'correction' => 'القيمة المعتمدة مطابقة للقيمة الحالية.',
                ]);
            }

            // تسجيل التصحيح
            FamilyDataReportLog::create([
                'report_id' => $report->id,
                'family_id' => $report->family_id,
                'member_id' => $report->member_id,
                'field_name' => $field,
                'old_value' => $oldValue,
                'new_value' => $newValue,
                'action_by' => $request->user()->id,
                'action_type' => 'correction',
                'notes' => 'تم تنفيذ التصحيح بناءً على مراجعة الإدارة.',
            ]);

            // تحديث البلاغ بعد نجاح التصحيح وتسجيله
            $report->status = 'completed';
            $report->reviewed_by = $request->user()->id;
            $report->reviewed_at = now();

            $report->save();
        });

        return redirect()
            ->route('admin.family-data-reports.show', $report)
            ->with('success', 'تم تنفيذ التصحيح وتسجيل القيمة القديمة والجديدة بنجاح.');
    }
}
