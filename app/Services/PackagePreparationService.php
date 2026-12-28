<?php

namespace App\Services;

use App\Models\AidPackage;
use App\Models\InventoryItem;
use App\Models\PackageBatch;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PackagePreparationService
{
    private const MAX_DECIMAL = '99999999.99';

    public function prepare(
        int $packageId,
        int $packageQuantity,
        ?int $preparedBy = null,
        ?string $notes = null
    ): PackageBatch {
        if ($packageQuantity < 1 || $packageQuantity > 10000) {
            throw new RuntimeException(
                'عدد الطرود يجب أن يكون بين 1 و10000.'
            );
        }

        return DB::transaction(function () use (
            $packageId,
            $packageQuantity,
            $preparedBy,
            $notes
        ) {

            // Lock the package to serialize preparation requests.
            $package = AidPackage::query()
                ->whereKey($packageId)
                ->lockForUpdate()
                ->firstOrFail();

            $packageItems = $package->packageItems()
                ->orderBy('inventory_item_id')
                ->get();

            if ($packageItems->isEmpty()) {
                throw new RuntimeException(
                    'لا يمكن تجهيز طرد بدون مكونات.'
                );
            }

            // Aggregate duplicate components.
            $requirements = [];

            foreach ($packageItems as $packageItem) {
                $itemId = (int) $packageItem->inventory_item_id;

                if (bccomp((string) $packageItem->quantity, '0', 2) <= 0) {
                    throw new RuntimeException(
                        'توجد كمية غير صالحة في مكونات الطرد.'
                    );
                }

                $required = bcmul(
                    (string) $packageItem->quantity,
                    (string) $packageQuantity,
                    2
                );

                if (!isset($requirements[$itemId])) {
                    $requirements[$itemId] = '0.00';
                }

                $requirements[$itemId] = bcadd(
                    $requirements[$itemId],
                    $required,
                    2
                );
            }

            // Lock raw materials in a consistent order.
            ksort($requirements);

            $inventoryItems = InventoryItem::query()
                ->whereIn('id', array_keys($requirements))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($inventoryItems->count() !== count($requirements)) {
                throw new RuntimeException(
                    'أحد مكونات الطرد غير موجود في المخزون.'
                );
            }

            // Validate all raw materials before changing anything.
            foreach ($requirements as $itemId => $required) {
                $item = $inventoryItems->get($itemId);

                if ($item->item_type !== 'food_item') {
                    throw new RuntimeException(
                        'مكونات الطرد يجب أن تكون مواد خام.'
                    );
                }

                if (
                    bccomp(
                        (string) $item->quantity,
                        $required,
                        2
                    ) < 0
                ) {
                    throw new RuntimeException(
                        'الكمية غير كافية من الصنف: ' .
                            $item->item_name
                    );
                }
            }

            // Lock the existing ready-package inventory record.
            $readyPackage = InventoryItem::query()
                ->where('aid_package_id', $package->id)
                ->lockForUpdate()
                ->first();

            if (
                $readyPackage &&
                $readyPackage->item_type !== 'ready_package'
            ) {
                throw new RuntimeException(
                    'سجل المخزون المرتبط بالطرد ليس من نوع طرد جاهز.'
                );
            }

            $currentReadyQuantity = $readyPackage
                ? (string) $readyPackage->quantity
                : '0.00';

            $newReadyQuantity = bcadd(
                $currentReadyQuantity,
                (string) $packageQuantity,
                2
            );

            if (
                bccomp(
                    $newReadyQuantity,
                    self::MAX_DECIMAL,
                    2
                ) > 0
            ) {
                throw new RuntimeException(
                    'رصيد الطرود الجاهزة سيتجاوز الحد المسموح.'
                );
            }

            // Create the preparation batch.
            $batch = PackageBatch::create([
                'package_id' => $package->id,
                'quantity' => $packageQuantity,
                'status' => 'completed',
                'prepared_by' => $preparedBy,
                'notes' => $notes,
            ]);

            // Deduct raw materials and record movements.
            foreach ($requirements as $itemId => $required) {
                $item = $inventoryItems->get($itemId);

                $item->quantity = bcsub(
                    (string) $item->quantity,
                    $required,
                    2
                );

                $item->save();

                $batch->items()->create([
                    'inventory_item_id' => $item->id,
                    'quantity_used' => $required,
                ]);

                $item->transactions()->create([
                    'transaction_type' => 'package_consumption',
                    'quantity' => $required,
                    'reference_id' => $batch->id,
                    'notes' => 'استهلاك مواد خام لدفعة التجهيز رقم ' .
                        $batch->id,
                ]);
            }

            // Create the ready-package inventory record if absent.
            if (!$readyPackage) {
                $readyPackage = InventoryItem::create([
                    'item_name' => $package->package_name,
                    'item_type' => 'ready_package',
                    'aid_package_id' => $package->id,
                    'quantity' => '0.00',
                    'unit' => 'طرد',
                    'expiry_date' => null,
                ]);
            }

            // Increase ready-package stock.
            $readyPackage->quantity = $newReadyQuantity;
            $readyPackage->save();

            // Record production movement.
            $readyPackage->transactions()->create([
                'transaction_type' => 'package_production',
                'quantity' => (string) $packageQuantity,
                'reference_id' => $batch->id,
                'notes' => 'إنتاج طرود جاهزة من دفعة التجهيز رقم ' .
                    $batch->id,
            ]);

            return $batch->load([
                'package',
                'items.inventoryItem',
            ]);
        }, 3);
    }
}
