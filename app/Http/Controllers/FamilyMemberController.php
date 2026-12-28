<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FamilyMemberController extends Controller
{
    /**
     * عرض جميع أفراد العائلات.
     */
    public function index()
    {
        $members = FamilyMember::with('family')
            ->orderByDesc('id')
            ->get();

        return view('family_members.index', compact('members'));
    }

    /**
     * عرض نموذج إضافة أفراد العائلة.
     */
    public function create(Request $request)
    {
        $families = Family::orderBy('family_number')->get();

        return view('family_members.create', compact('families'));
    }

    /**
     * إضافة أفراد جدد للعائلة.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'family_id' => [
                'required',
                'exists:families,id',
            ],

            'members' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'members.*.full_name' => [
                'required',
                'string',
                'max:150',
            ],

            'members.*.national_id' => [
                'required',
                'string',
                'max:20',
                'distinct',
                Rule::unique('family_members', 'national_id'),
                Rule::unique('users', 'national_id'),
            ],

            'members.*.relationship' => [
                'required',
                Rule::in([
                    'زوجة',
                    'ابن',
                    'ابنة',
                    'أب',
                    'أم',
                    'أخ',
                    'أخت',
                    'أخرى',
                ]),
            ],

            'members.*.birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ], [
            'members.*.full_name.required' =>
            'اسم الفرد مطلوب.',

            'members.*.national_id.required' =>
            'رقم الهوية مطلوب لكل فرد.',

            'members.*.national_id.unique' =>
            'رقم الهوية مسجل مسبقاً.',

            'members.*.national_id.distinct' =>
            'لا يمكن تكرار رقم الهوية ضمن الأفراد المضافين.',

            'members.*.relationship.in' =>
            'صلة القرابة غير صحيحة.',

            'members.*.birth_date.required' =>
            'تاريخ الميلاد مطلوب.',

            'members.*.birth_date.before_or_equal' =>
            'تاريخ الميلاد لا يمكن أن يكون في المستقبل.',
        ]);

        DB::transaction(function () use ($validated) {

            $family = Family::findOrFail($validated['family_id']);

            foreach ($validated['members'] as $memberData) {

                $family->members()->create([
                    'full_name' => $memberData['full_name'],
                    'national_id' => $memberData['national_id'],
                    'relationship' => $memberData['relationship'],
                    'birth_date' => $memberData['birth_date'],
                ]);
            }

            $family->members_count = $family->members()->count();
            $family->save();
        });

        $membersCount = count($validated['members']);

        return redirect()
            ->route('families.show', $validated['family_id'])
            ->with(
                'success',
                "تمت إضافة {$membersCount} أفراد للعائلة بنجاح."
            );
    }

    /**
     * عرض نموذج تعديل الفرد.
     */
    public function edit($id)
    {
        $member = FamilyMember::with('family')->findOrFail($id);

        if ($this->isProtectedMember($member)) {
            return redirect()
                ->route('families.show', $member->family_id)
                ->with(
                    'error',
                    'لا يمكن تعديل سجل رب الأسرة الحالي أو السابق من صفحة الأفراد.'
                );
        }

        return view('family_members.edit', compact('member'));
    }

    /**
     * تحديث بيانات الفرد.
     */
    public function update(Request $request, $id)
    {
        $member = FamilyMember::with('family')->findOrFail($id);
        $family = $member->family;

        if ($this->isProtectedMember($member)) {
            return redirect()
                ->route('families.show', $family->id)
                ->with(
                    'error',
                    'لا يمكن تعديل سجل رب الأسرة الحالي أو السابق.'
                );
        }

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:150',
            ],

            'national_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('family_members', 'national_id')
                    ->ignore($member->id),
                Rule::unique('users', 'national_id'),
            ],

            'relationship' => [
                'required',
                Rule::in([
                    'زوجة',
                    'ابن',
                    'ابنة',
                    'أب',
                    'أم',
                    'أخ',
                    'أخت',
                    'أخرى',
                ]),
            ],

            'birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ], [
            'national_id.required' =>
            'رقم الهوية مطلوب.',

            'national_id.unique' =>
            'رقم الهوية مسجل مسبقاً.',

            'birth_date.required' =>
            'تاريخ الميلاد مطلوب.',

            'birth_date.before_or_equal' =>
            'تاريخ الميلاد لا يمكن أن يكون في المستقبل.',
        ]);

        DB::transaction(function () use ($member, $family, $validated) {

            $member->update($validated);

            $family->members_count = $family->members()->count();
            $family->save();
        });

        return redirect()
            ->route('families.show', $family->id)
            ->with('success', 'تم تحديث بيانات الفرد بنجاح.');
    }

    /**
     * حذف فرد من العائلة.
     */
    public function destroy($id)
    {
        $member = FamilyMember::with('family')->findOrFail($id);
        $family = $member->family;

        if ($this->isProtectedMember($member)) {
            return redirect()
                ->route('families.show', $family->id)
                ->with(
                    'error',
                    'لا يمكن حذف سجل رب الأسرة الحالي أو السابق.'
                );
        }

        DB::transaction(function () use ($member, $family) {

            $member->delete();

            $family->members_count = $family->members()->count();
            $family->save();
        });

        return redirect()
            ->route('families.show', $family->id)
            ->with(
                'success',
                'تم حذف الفرد وتحديث عدد أفراد الأسرة بنجاح.'
            );
    }

    /**
     * تحديد السجلات المحمية.
     */
    private function isProtectedMember(FamilyMember $member): bool
    {
        // حماية رب الأسرة الحالي والسابق.
        if (in_array($member->relationship, [
            'رب الأسرة',
            'رب أسرة سابق',
        ], true)) {
            return true;
        }

        // حماية رب الأسرة الحالي عن طريق رقم الهوية.
        if (
            $member->national_id !== null &&
            $member->national_id === $member->family->head_national_id
        ) {
            return true;
        }

        // حماية السجلات القديمة التي كانت علاقتها "أخرى"
        // ولها حساب مواطن مرتبط بنفس رقم الهوية.
        if (
            $member->relationship === 'أخرى' &&
            $member->national_id !== null &&
            User::where('national_id', $member->national_id)
            ->where('role', 'citizen')
            ->exists()
        ) {
            return true;
        }

        return false;
    }
}
