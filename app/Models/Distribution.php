<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distribution extends Model
{
    protected $table = 'distributions';

    public $timestamps = false;

    protected $fillable = [
        'cycle_id',
        'family_id',
        'package_id',
        'distribution_date',
        'status',
        'received_by',
        'notes',
    ];

    protected $casts = [
        'distribution_date' => 'date',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(DistributionCycle::class, 'cycle_id');
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(AidPackage::class, 'package_id');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function history(): HasMany
    {
        return $this->hasMany(DistributionHistory::class, 'distribution_id');
    }
}
