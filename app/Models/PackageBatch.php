<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackageBatch extends Model
{
    protected $table = 'package_batches';

    public $timestamps = false;

    protected $fillable = [
        'package_id',
        'quantity',
        'status',
        'prepared_by',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'created_at' => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(AidPackage::class, 'package_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PackageBatchItem::class, 'batch_id');
    }
}
