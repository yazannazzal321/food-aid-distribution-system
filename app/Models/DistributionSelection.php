<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DistributionSelection extends Model
{
    protected $table = 'distribution_selections';

    public $timestamps = false;

    protected $fillable = [
        'cycle_id',
        'status',
        'selected_count',
        'created_by',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'selected_count' => 'integer',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // دورة التوزيع المرتبطة بالقائمة
    public function cycle(): BelongsTo
    {
        return $this->belongsTo(
            DistributionCycle::class,
            'cycle_id'
        );
    }

    // العائلات الموجودة في قائمة الاختيار
    public function items(): HasMany
    {
        return $this->hasMany(
            DistributionSelectionItem::class,
            'selection_id'
        );
    }

    // المستخدم الذي أنشأ القائمة
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // المستخدم الذي اعتمد القائمة
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    // سجل مراجعة واعتماد القائمة
    public function history(): HasMany
    {
        return $this->hasMany(
            DistributionSelectionHistory::class,
            'selection_id'
        );
    }
}
