<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionCycle extends Model
{
    protected $table = 'distribution_cycles';

    public $timestamps = false;

    protected $fillable = [
        'cycle_name',
        'package_id',
        'start_date',
        'end_date',
        'allocated_packages',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'allocated_packages' => 'integer',
        'created_at' => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(AidPackage::class, 'package_id');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'cycle_id');
    }

    // قائمة اختيار المستفيدين الخاصة بالدورة
    public function selection(): HasOne
    {
        return $this->hasOne(
            DistributionSelection::class,
            'cycle_id'
        );
    }
}
