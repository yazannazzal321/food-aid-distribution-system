<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    // عرض أصناف المخزون
    public function index()
    {
        $items = InventoryItem::with('aidPackage')
            ->orderBy('id', 'desc')
            ->get();

        return view('inventory_items.index', compact('items'));
    }

    // صفحة إضافة مادة خام
    public function create()
    {
        return view('inventory_items.create');
    }

    // حفظ مادة خام جديدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:150',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
        ]);

        $validated['item_type'] = 'food_item';
        $validated['aid_package_id'] = null;

        InventoryItem::create($validated);

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'تمت إضافة المادة الخام إلى المخزون بنجاح.');
    }

    // صفحة تعديل مادة خام
    public function edit($id)
    {
        $item = InventoryItem::findOrFail($id);

        if ($item->item_type !== 'food_item') {
            return redirect()
                ->route('inventory-items.index')
                ->with('error', 'لا يمكن تعديل الطرود الجاهزة من هذه الصفحة.');
        }

        return view('inventory_items.edit', compact('item'));
    }

    // تحديث بيانات مادة خام
    public function update(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);

        if ($item->item_type !== 'food_item') {
            return redirect()
                ->route('inventory-items.index')
                ->with('error', 'لا يمكن تعديل الطرود الجاهزة من هذه الصفحة.');
        }

        $validated = $request->validate([
            'item_name' => 'required|string|max:150',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
        ]);

        $item->update($validated);

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'تم تحديث بيانات المادة الخام بنجاح.');
    }

    // حذف صنف من المخزون
    public function destroy($id)
    {
        $item = InventoryItem::findOrFail($id);

        if ($item->item_type !== 'food_item') {
            return redirect()
                ->route('inventory-items.index')
                ->with('error', 'لا يمكن حذف الطرود الجاهزة من هذه الصفحة.');
        }

        if (
            $item->packageItems()->exists() ||
            $item->packageBatchItems()->exists() ||
            $item->transactions()->exists()
        ) {
            return redirect()
                ->route('inventory-items.index')
                ->with('error', 'لا يمكن حذف هذا الصنف لأنه مرتبط بمكونات طرود أو حركات مخزون.');
        }

        $item->delete();

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'تم حذف المادة الخام من المخزون بنجاح.');
    }
}
