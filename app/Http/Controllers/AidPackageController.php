<?php

namespace App\Http\Controllers;

use App\Models\AidPackage;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AidPackageController extends Controller
{
    // عرض جميع الطرود الغذائية
    public function index()
    {
        $packages = AidPackage::with('packageItems.inventoryItem')
            ->orderBy('id', 'desc')
            ->get();

        return view('aid_packages.index', compact('packages'));
    }

    // صفحة إنشاء طرد جديد
    public function create()
    {
        $inventoryItems = InventoryItem::where('item_type', 'food_item')
            ->orderBy('item_name')
            ->get();

        return view('aid_packages.create', compact('inventoryItems'));
    }

    // حفظ طرد جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:150',
            'description' => 'nullable|string',

            'items' => 'required|array|min:1',

            'items.*.inventory_item_id' => [
                'required',
                'distinct',
                Rule::exists('inventory_items', 'id')
                    ->where('item_type', 'food_item'),
            ],

            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $package = AidPackage::create([
                'package_name' => $validated['package_name'],
                'description' => $validated['description'] ?? null,
            ]);

            $package->packageItems()->createMany($validated['items']);
        });

        return redirect()
            ->route('aid-packages.index')
            ->with('success', 'تم إنشاء الطرد الغذائي وحفظ مكوناته بنجاح.');
    }

    // عرض تفاصيل الطرد
    public function show($id)
    {
        $package = AidPackage::with('packageItems.inventoryItem')
            ->findOrFail($id);

        return view('aid_packages.show', compact('package'));
    }

    // صفحة تعديل الطرد
    public function edit($id)
    {
        $package = AidPackage::with('packageItems.inventoryItem')
            ->findOrFail($id);

        $inventoryItems = InventoryItem::where('item_type', 'food_item')
            ->orderBy('item_name')
            ->get();

        return view('aid_packages.edit', compact(
            'package',
            'inventoryItems'
        ));
    }

    // تحديث بيانات الطرد ومحتوياته
    public function update(Request $request, $id)
    {
        $package = AidPackage::findOrFail($id);

        // منع تعديل الطرد إذا كان مرتبطًا بتوزيعات سابقة
        if ($package->distributions()->exists()) {
            return redirect()
                ->route('aid-packages.index')
                ->with('error', 'لا يمكن تعديل هذا الطرد لأنه مرتبط بتوزيعات مسجلة.');
        }

        $validated = $request->validate([
            'package_name' => 'required|string|max:150',
            'description' => 'nullable|string',

            'items' => 'required|array|min:1',

            'items.*.inventory_item_id' => [
                'required',
                'distinct',
                Rule::exists('inventory_items', 'id')
                    ->where('item_type', 'food_item'),
            ],

            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($package, $validated) {

            $package->update([
                'package_name' => $validated['package_name'],
                'description' => $validated['description'] ?? null,
            ]);

            $package->packageItems()->delete();

            $package->packageItems()->createMany($validated['items']);
        });

        return redirect()
            ->route('aid-packages.index')
            ->with('success', 'تم تحديث بيانات الطرد ومحتوياته بنجاح.');
    }

    // حذف الطرد
    public function destroy($id)
    {
        $package = AidPackage::findOrFail($id);

        if ($package->distributions()->exists()) {
            return redirect()
                ->route('aid-packages.index')
                ->with('error', 'لا يمكن حذف هذا الطرد لأنه مرتبط بتوزيعات مسجلة.');
        }

        DB::transaction(function () use ($package) {
            $package->packageItems()->delete();
            $package->delete();
        });

        return redirect()
            ->route('aid-packages.index')
            ->with('success', 'تم حذف الطرد الغذائي بنجاح.');
    }
}
