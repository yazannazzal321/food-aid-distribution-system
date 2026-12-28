<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class CitizenPasswordController extends Controller
{
    /**
     * عرض صفحة تغيير كلمة المرور.
     */
    public function edit()
    {
        return view('citizen.password');
    }

    /**
     * تحديث كلمة مرور المواطن.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'password' => [
                'required',
                'confirmed',
                'string',
                Password::min(8),
                Rule::notIn([$user->national_id]),
            ],
        ], [
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'password.not_in' => 'يجب ألا تكون كلمة المرور الجديدة رقم الهوية.',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.',
        ]);

        // تحديث كلمة المرور
        // Model cast يتولى تشفيرها تلقائياً.
        $user->password = $validated['password'];

        // إلغاء إجبار تغيير كلمة المرور
        $user->must_change_password = false;

        $user->save();

        return redirect()
            ->route('citizen.dashboard')
            ->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }
}
