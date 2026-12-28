<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class FamilyController extends Controller
{
    // عرض جميع العائلات والبحث عنها
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $families = Family::with('members', 'citizenAccount')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('family_number', 'LIKE', "%{$search}%")
                        ->orWhere('head_national_id', 'LIKE', "%{$search}%")
                        ->orWhere('head_of_family', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('families.index', compact('families', 'search'));
    }

    // عرض نموذج إضافة عائلة
    public function create()
    {
        return view('families.create');
    }

    // إضافة عائلة جديدة وإنشاء حساب المواطن
    public function store(Request $request)
    {
        $validated = $request->validate([
            'head_of_family' => 'required|string|max:150',

            'head_national_id' => [
                'required',
                'string',
                'max:20',
                'unique:families,head_national_id',
                'unique:family_members,national_id',
                'unique:users,national_id',
            ],

            'head_birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'address' => 'nullable|string|max:255',

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ], [
            'head_of_family.required' => 'اسم رب الأسرة مطلوب.',
            'head_national_id.required' => 'رقم هوية رب الأسرة مطلوب.',
            'head_national_id.unique' => 'رقم الهوية مسجل مسبقاً.',
            'head_birth_date.required' => 'تاريخ ميلاد رب الأسرة مطلوب.',
            'head_birth_date.date' => 'تاريخ الميلاد غير صالح.',
            'head_birth_date.before_or_equal' => 'تاريخ الميلاد لا يمكن أن يكون في المستقبل.',
        ]);

        DB::transaction(function () use ($validated) {

            $lastFamilyNumber = Family::query()
                ->orderByRaw('CAST(family_number AS UNSIGNED) DESC')
                ->value('family_number');

            $familyNumber = $lastFamilyNumber
                ? (string) ((int) $lastFamilyNumber + 1)
                : '1';

            $headBirthDate = $validated['head_birth_date'];

            unset($validated['head_birth_date']);

            $validated['family_number'] = $familyNumber;
            $validated['members_count'] = 1;

            $family = Family::create($validated);

            // إضافة رب الأسرة كفرد في العائلة
            $family->members()->create([
                'full_name' => $family->head_of_family,
                'national_id' => $family->head_national_id,
                'relationship' => 'رب الأسرة',
                'birth_date' => $headBirthDate,
            ]);

            // إنشاء حساب المواطن
            User::create([
                'national_id' => $family->head_national_id,
                'full_name' => $family->head_of_family,
                'phone' => null,
                'password' => $family->head_national_id,
                'role' => 'citizen',
                'is_active' => $family->status === 'active',
                'must_change_password' => true,
            ]);
        });

        return redirect()
            ->route('families.index')
            ->with('success', 'تمت إضافة العائلة وإنشاء حساب المواطن بنجاح.');
    }

    // عرض نموذج تعديل العائلة
    public function edit($id)
    {
        $family = Family::with([
            'members',
            'citizenAccount',
        ])->findOrFail($id);

        return view('families.edit', compact('family'));
    }

    // تحديث بيانات العائلة وحساب المواطن
    public function update(Request $request, $id)
    {
        $family = Family::with('members')->findOrFail($id);

        $oldNationalId = $family->head_national_id;

        // حساب رب الأسرة الحالي
        $citizenUser = User::where('national_id', $oldNationalId)
            ->where('role', 'citizen')
            ->first();

        // سجل رب الأسرة الحالي
        $oldHeadMember = $family->members()
            ->where('national_id', $oldNationalId)
            ->first();

        if (!$oldHeadMember) {
            $oldHeadMember = $family->members()
                ->where('relationship', 'رب الأسرة')
                ->first();
        }

        $newNationalId = $request->input('head_national_id');

        $identityChanged = $newNationalId !== $oldNationalId;

        // التحقق من نوع التغيير
        $request->validate([
            'head_change_type' => [
                $identityChanged ? 'required' : 'nullable',
                Rule::in(['correction', 'replacement']),
            ],
        ], [
            'head_change_type.required' =>
            'يرجى تحديد هل التغيير تصحيح لرقم الهوية أم تغيير رب الأسرة.',
        ]);

        $changeType = $request->input('head_change_type');

        // البحث عن الفرد الجديد عند تغيير رب الأسرة
        $newHeadMember = null;

        if ($identityChanged && $changeType === 'replacement') {
            $newHeadMember = $family->members()
                ->where('national_id', $newNationalId)
                ->first();
        }

        // منع تكرار رقم الهوية في العائلات
        $familyUniqueRule = Rule::unique(
            'families',
            'head_national_id'
        )->ignore($family->id);

        // منع تكرار رقم الهوية في حسابات المستخدمين
        $userUniqueRule = Rule::unique(
            'users',
            'national_id'
        );

        if (
            (!$identityChanged || $changeType === 'correction')
            && $citizenUser
        ) {
            $userUniqueRule->ignore($citizenUser->id);
        }

        // منع تكرار رقم الهوية بين أفراد العائلة
        $memberUniqueRule = Rule::unique(
            'family_members',
            'national_id'
        );

        if ($identityChanged && $changeType === 'replacement') {
            if ($newHeadMember) {
                $memberUniqueRule->ignore($newHeadMember->id);
            }
        } else {
            $memberUniqueRule->ignore($oldHeadMember?->id);
        }

        $validated = $request->validate([
            'head_of_family' => 'required|string|max:150',

            'head_national_id' => [
                'required',
                'string',
                'max:20',
                $familyUniqueRule,
                $userUniqueRule,
                $memberUniqueRule,
            ],

            'head_birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'address' => 'nullable|string|max:255',

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ], [
            'head_of_family.required' => 'اسم رب الأسرة مطلوب.',
            'head_national_id.required' => 'رقم هوية رب الأسرة مطلوب.',
            'head_national_id.unique' => 'رقم الهوية مستخدم مسبقاً.',
            'head_birth_date.required' => 'تاريخ ميلاد رب الأسرة مطلوب.',
            'head_birth_date.date' => 'تاريخ الميلاد غير صالح.',
            'head_birth_date.before_or_equal' => 'تاريخ الميلاد لا يمكن أن يكون في المستقبل.',
        ]);

        DB::transaction(function () use (
            $family,
            $validated,
            $citizenUser,
            $oldHeadMember,
            $newHeadMember,
            $identityChanged,
            $changeType
        ) {

            $headBirthDate = $validated['head_birth_date'];

            unset($validated['head_birth_date']);

            $newNationalId = $validated['head_national_id'];

            // تحديث بيانات العائلة
            $family->update($validated);

            /*
             * الحالة الأولى:
             * عدم تغيير الهوية أو تصحيح هوية الشخص نفسه
             */
            if (!$identityChanged || $changeType === 'correction') {

                // تحديث سجل رب الأسرة
                if ($oldHeadMember) {

                    $oldHeadMember->update([
                        'full_name' => $validated['head_of_family'],
                        'national_id' => $newNationalId,
                        'relationship' => 'رب الأسرة',
                        'birth_date' => $headBirthDate,
                    ]);
                } else {

                    $family->members()->create([
                        'full_name' => $validated['head_of_family'],
                        'national_id' => $newNationalId,
                        'relationship' => 'رب الأسرة',
                        'birth_date' => $headBirthDate,
                    ]);
                }

                // تحديث الحساب مع الاحتفاظ بكلمة المرور
                if ($citizenUser) {

                    $citizenUser->update([
                        'national_id' => $newNationalId,
                        'full_name' => $validated['head_of_family'],
                    ]);
                } else {

                    User::create([
                        'national_id' => $newNationalId,
                        'full_name' => $validated['head_of_family'],
                        'phone' => null,
                        'password' => $newNationalId,
                        'role' => 'citizen',
                        'is_active' => $validated['status'] === 'active',
                        'must_change_password' => true,
                    ]);
                }
            } else {

                /*
                 * الحالة الثانية:
                 * تغيير رب الأسرة إلى شخص آخر
                 */

                // الاحتفاظ بسجل رب الأسرة السابق بعلاقة واضحة
                if ($oldHeadMember) {
                    $oldHeadMember->update([
                        'relationship' => 'رب أسرة سابق',
                    ]);
                }

                // تعطيل حساب رب الأسرة السابق
                if ($citizenUser) {
                    $citizenUser->update([
                        'is_active' => false,
                    ]);
                }

                // تحويل الفرد الموجود إلى رب الأسرة الجديد
                if ($newHeadMember) {

                    $newHeadMember->update([
                        'full_name' => $validated['head_of_family'],
                        'relationship' => 'رب الأسرة',
                        'birth_date' => $headBirthDate,
                    ]);
                } else {

                    // إضافة الشخص الجديد إلى أفراد العائلة
                    $family->members()->create([
                        'full_name' => $validated['head_of_family'],
                        'national_id' => $newNationalId,
                        'relationship' => 'رب الأسرة',
                        'birth_date' => $headBirthDate,
                    ]);
                }

                // إنشاء حساب المواطن الجديد
                User::create([
                    'national_id' => $newNationalId,
                    'full_name' => $validated['head_of_family'],
                    'phone' => null,
                    'password' => $newNationalId,
                    'role' => 'citizen',
                    'is_active' => $validated['status'] === 'active',
                    'must_change_password' => true,
                ]);
            }

            // تعطيل الحساب الحالي إذا كانت العائلة غير نشطة
            if ($validated['status'] === 'inactive') {
                $family->citizenAccount()->update([
                    'is_active' => false,
                ]);
            }

            // تحديث عدد أفراد العائلة
            $family->update([
                'members_count' => $family->members()->count(),
            ]);
        });

        return redirect()
            ->route('families.show', $family->id)
            ->with('success', 'تم تحديث بيانات العائلة وحساب المواطن بنجاح.');
    }

    // عرض تفاصيل العائلة
    public function show($id)
    {
        $family = Family::with([
            'members',
            'distributions',
            'citizenAccount',
        ])->findOrFail($id);

        return view('families.show', compact('family'));
    }

    // منع الحذف النهائي حفاظاً على السجلات التاريخية
    public function destroy($id)
    {
        $family = Family::findOrFail($id);

        return redirect()
            ->route('families.show', $family->id)
            ->with(
                'error',
                'لا يمكن حذف العائلة نهائياً حفاظاً على سجلاتها وتاريخ المساعدات. يمكنك تعطيل العائلة بدلاً من ذلك.'
            );
    }
}
