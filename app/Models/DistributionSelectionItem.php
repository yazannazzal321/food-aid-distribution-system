<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionSelectionItem extends Model
{
    protected $table = 'distribution_selection_items';

    public $timestamps = false;

    protected $fillable = [
        'selection_id',
        'family_id',
        'priority_rank',
        'children_count',
        'elderly_count',
        'adults_count',
        'total_members_count',
        'missing_birth_dates',
        'needs_review',
        'status',
        'notes',
        'review_status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    protected $casts = [
        'priority_rank' => 'integer',
        'children_count' => 'integer',
        'elderly_count' => 'integer',
        'adults_count' => 'integer',
        'total_members_count' => 'integer',
        'missing_birth_dates' => 'integer',
        'needs_review' => 'boolean',
        'reviewed_by' => 'integer',
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function selection(): BelongsTo
    {
        return $this->belongsTo(
            DistributionSelection::class,
            'selection_id'
        );
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(
            Family::class,
            'family_id'
        );
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}
