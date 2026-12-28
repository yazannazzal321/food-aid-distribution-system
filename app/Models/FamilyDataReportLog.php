<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyDataReportLog extends Model
{
    protected $table = 'family_data_report_logs';

    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'family_id',
        'member_id',
        'field_name',
        'old_value',
        'new_value',
        'action_by',
        'action_type',
        'notes',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // البلاغ المرتبط بالتصحيح
    public function report(): BelongsTo
    {
        return $this->belongsTo(FamilyDataReport::class, 'report_id');
    }

    // العائلة صاحبة البيانات
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    // الفرد الذي تم تصحيح بياناته
    public function member(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'member_id');
    }

    // المدير أو الموظف الذي نفذ التصحيح
    public function actionUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
