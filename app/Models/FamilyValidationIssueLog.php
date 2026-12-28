<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyValidationIssueLog extends Model
{
    protected $table = 'family_validation_issue_logs';

    public $timestamps = false;

    protected $fillable = [
        'issue_id',
        'family_id',
        'family_member_id',
        'action',
        'old_status',
        'new_status',
        'action_by',
        'notes',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function issue(): BelongsTo
    {
        return $this->belongsTo(
            FamilyValidationIssue::class,
            'issue_id'
        );
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(
            Family::class,
            'family_id'
        );
    }

    public function familyMember(): BelongsTo
    {
        return $this->belongsTo(
            FamilyMember::class,
            'family_member_id'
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
