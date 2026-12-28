<?php

namespace App\Http\Controllers;

use App\Models\AidPackage;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AidReceiptController extends Controller
{
    // عرض صفحة استلام المساعدات
    public function create()
    {
        $foodItems = InventoryItem::where('item_type', 'food_item')
            ->orderBy('item_name')
            ->get();

        $packages = AidPackage::orderBy('package_name')->get();

        return view('aid_receipts.create', compact(
            'foodItems',
            'packages'
        ));
    }

    // حفظ عملية استلام المساعدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receipt_type' => [
                'required',
                Rule::in(['food_item', 'ready_package']),
            ],

            'item_id' => [
                'required',
                'integer',
            ],

            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999999.99',
            ],

            'donor_name' => [
                'required',
                'string',
                'max:150',
            ],

            'received_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            if ($validated['receipt_type'] === 'food_item') {

                // التأكد من وجود المادة الخام وقفل سجلها
                $item = InventoryItem::whereKey($validated['item_id'])
                    ->where('item_type', 'food_item')
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    throw ValidationException::withMessages([
                        'item_id' => 'المادة الغذائية المحددة غير موجودة.',
                    ]);
                }
            } else {

                // قفل تعريف الطرد لمنع إنشاء سجل مخزون مكرر
                $package = AidPackage::whereKey($validated['item_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$package) {
                    throw ValidationException::withMessages([
                        'item_id' => 'الطرد الغذائي المحدد غير موجود.',
                    ]);
                }

                // البحث عن رصيد الطرد الجاهز
                $item = InventoryItem::where('aid_package_id', $package->id)
                    ->lockForUpdate()
                    ->first();

                // إنشاء سجل المخزون عند أول استلام فقط
                if (!$item) {
                    $item = InventoryItem::create([
                        'item_name' => $package->package_name,
                        'item_type' => 'ready_package',
                        'aid_package_id' => $package->id,
                        'quantity' => '0.00',
                        'unit' => 'طرد',
                        'expiry_date' => null,
                    ]);
                }
            }

            // حساب الرصيد الجديد بدقة عشرية
            $newQuantity = bcadd(
                (string) $item->quantity,
                (string) $validated['quantity'],
                2
            );

            if (bccomp($newQuantity, '99999999.99', 2) > 0) {
                throw new RuntimeException(
                    'الرصيد الجديد سيتجاوز الحد المسموح به.'
                );
            }

            // تحديث رصيد المخزون
            $item->quantity = $newQuantity;
            $item->save();

            // تسجيل حركة الاستلام
            $transaction = new InventoryTransaction();

            $transaction->inventory_item_id = $item->id;
            $transaction->transaction_type = 'purchase';
            $transaction->quantity = $validated['quantity'];
            $transaction->donor_name = $validated['donor_name'];
            $transaction->received_date = $validated['received_date'];
            $transaction->notes = $validated['notes'] ?? null;

            $transaction->save();
        });

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'تم تسجيل استلام المساعدة وتحديث المخزون بنجاح.');
    }
    // عرض سجل المساعدات الواردة
    public function index()
    {
        $receipts = InventoryTransaction::with('inventoryItem')
            ->where('transaction_type', 'purchase')
            ->orderBy('received_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('aid_receipts.index', compact('receipts'));
    }
}
