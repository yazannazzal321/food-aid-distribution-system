<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        // توجيه المواطن حسب حالة كلمة المرور
        if ($user->role === 'citizen') {

            if ($user->must_change_password) {
                return redirect()->route('citizen.password.edit');
            }

            return redirect()->route('citizen.dashboard');
        }

        // توجيه المدير والموظف
        return redirect()->route('dashboard');
    }
}
