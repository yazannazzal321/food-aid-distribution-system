<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\FamilyDataReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FamilyDataReportController extends Controller
{
    /**
     * عرض نموذج تقديم بلاغ.
     */
    public function create(Request $request)
    {
        $family = Family::with('members')
            ->where('head_national_id', $request->user()->national_id)
            ->firstOrFail();

        return view('citizen.reports.create', compact('family'));
    }

    /**
     * حفظ بلاغ جديد.
     */
    public function store(Request $request)
    {
        $family = Family::where(
            'head_national_id',
            $request->user()->national_id
        )->firstOrFail();

        $memberRequiredFields = [
            'national_id',
            'full_name',
            'birth_date',
            'relationship',
        ];

        $familyFields = [
            'address',
            'members_count',
        ];

        $fieldName = $request->input('field_name');

        $memberRequired = in_array($fieldName, $memberRequiredFields);
        $familyField = in_array($fieldName, $familyFields);

        // تحديد قواعد التحقق من الفرد حسب نوع البلاغ
        $memberRules = ['nullable'];

        if ($memberRequired) {
            $memberRules = [
                'required',
                Rule::exists('family_members', 'id')
                    ->where('family_id', $family->id),
            ];
        } elseif ($familyField) {
            $memberRules = ['prohibited'];
        } else {
            $memberRules[] = Rule::exists('family_members', 'id')
                ->where('family_id', $family->id);
        }

        $validated = $request->validate([
            'member_id' => $memberRules,

            'field_name' => [
                'required',
                Rule::in([
                    'national_id',
                    'full_name',
                    'birth_date',
                    'relationship',
                    'address',
                    'members_count',
                    'other',
                ]),
            ],

            'description' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],

            'suggested_value' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'member_id.required' => 'يرجى تحديد الفرد الذي توجد مشكلة في بياناته.',
            'member_id.prohibited' => 'هذا النوع من البلاغات يتعلق ببيانات العائلة وليس بفرد محدد.',
            'member_id.exists' => 'الفرد المحدد غير تابع لعائلتك.',
            'field_name.required' => 'يرجى تحديد نوع الخطأ.',
            'field_name.in' => 'نوع الخطأ المحدد غير صحيح.',
            'description.required' => 'يرجى شرح المشكلة.',
            'description.min' => 'يجب أن يكون وصف المشكلة 10 أحرف على الأقل.',
            'description.max' => 'وصف المشكلة طويل جدًا.',
            'suggested_value.max' => 'القيمة المقترحة طويلة جدًا.',
        ]);

        FamilyDataReport::create([
            'family_id' => $family->id,
            'member_id' => $validated['member_id'] ?? null,
            'user_id' => $request->user()->id,
            'field_name' => $validated['field_name'],
            'description' => $validated['description'],
            'suggested_value' => $validated['suggested_value'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('citizen.reports.index')
            ->with('success', 'تم إرسال بلاغك بنجاح، وسيتم مراجعته من الإدارة.');
    }

    /**
     * عرض بلاغات المواطن السابقة.
     */
    public function index(Request $request)
    {
        $reports = FamilyDataReport::with('member')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('citizen.reports.index', compact('reports'));
    }
}
