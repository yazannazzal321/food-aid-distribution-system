<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class InventoryTransactionController extends Controller
{
    // عرض سجل حركات المخزون
    public function index(Request $request)
    {
        $query = InventoryTransaction::with('inventoryItem');

        // فلترة حسب نوع الحركة
        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        // فلترة حسب الصنف
        if ($request->filled('item_id')) {
            $query->where('inventory_item_id', $request->item_id);
        }

        $transactions = $query
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $inventoryItems = \App\Models\InventoryItem::orderBy('item_name')
            ->get();

        return view('inventory_transactions.index', compact(
            'transactions',
            'inventoryItems'
        ));
    }
}
