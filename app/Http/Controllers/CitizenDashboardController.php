<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Family;

class CitizenDashboardController extends Controller
{
    /**
     * عرض لوحة المواطن.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // البحث عن العائلة باستخدام رقم هوية رب الأسرة
        $family = Family::with([
            'members',
            'distributions.cycle',
            'distributions.package',
        ])
            ->where('head_national_id', $user->national_id)
            ->first();

        return view('citizen.dashboard', compact('family'));
    }
}
