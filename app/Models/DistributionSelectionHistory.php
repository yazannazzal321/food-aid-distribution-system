<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionSelectionHistory extends Model
{
    protected $table = 'distribution_selection_history';

    public $timestamps = false;

    protected $fillable = [
        'selection_id',
        'action',
        'action_by',
        'action_date',
        'reason',
        'notes',
    ];

    protected $casts = [
        'action_date' => 'datetime',
    ];

    public function selection(): BelongsTo
    {
        return $this->belongsTo(
            DistributionSelection::class,
            'selection_id'
        );
    }

    public function actionBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'action_by'
        );
    }
}
