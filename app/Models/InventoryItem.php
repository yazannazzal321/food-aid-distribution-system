<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    protected $table = 'inventory_items';

    public $timestamps = false;

    protected $fillable = [
        'item_name',
        'item_type',
        'aid_package_id',
        'quantity',
        'unit',
        'expiry_date',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class, 'inventory_item_id');
    }

    public function packageBatchItems(): HasMany
    {
        return $this->hasMany(PackageBatchItem::class, 'inventory_item_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'inventory_item_id');
    }

    public function aidPackage(): BelongsTo
    {
        return $this->belongsTo(AidPackage::class, 'aid_package_id');
    }
}
