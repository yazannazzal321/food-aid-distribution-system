<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionHistory extends Model
{
    protected $table = 'distribution_history';

    public $timestamps = false;

    protected $fillable = [
        'distribution_id',
        'action',
        'action_by',
        'notes',
    ];

    protected $casts = [
        'action_date' => 'datetime',
    ];

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class, 'distribution_id');
    }

    public function actionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
