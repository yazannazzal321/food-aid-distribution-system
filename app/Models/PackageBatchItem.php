<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageBatchItem extends Model
{
    protected $table = 'package_batch_items';

    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'inventory_item_id',
        'quantity_used',
    ];

    protected $casts = [
        'quantity_used' => 'decimal:2',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PackageBatch::class, 'batch_id');
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
