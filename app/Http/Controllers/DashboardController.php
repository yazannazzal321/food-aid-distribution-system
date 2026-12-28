<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\AidPackage;
use App\Models\InventoryItem;
use App\Models\Distribution;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'families' => Family::count(),
            'familyMembers' => FamilyMember::count(),
            'packages' => AidPackage::count(),
            'inventoryItems' => InventoryItem::count(),
            'distributions' => Distribution::count(),
            'users' => User::count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
