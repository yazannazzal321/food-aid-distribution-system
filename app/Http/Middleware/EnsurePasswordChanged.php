<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // التأكد من أن المستخدم مسجل الدخول
        if (!$user) {
            return redirect()->route('login');
        }

        // إجبار المواطن على تغيير كلمة المرور الأولية
        if (
            $user->role === 'citizen' &&
            $user->must_change_password
        ) {
            if (!$request->routeIs('citizen.password.*')) {
                return redirect()->route('citizen.password.edit');
            }
        }

        return $next($request);
    }
}
