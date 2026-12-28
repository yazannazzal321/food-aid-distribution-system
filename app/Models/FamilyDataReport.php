<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyDataReport extends Model
{
    protected $table = 'family_data_reports';

    protected $fillable = [
        'family_id',
        'member_id',
        'user_id',
        'field_name',
        'description',
        'suggested_value',
        'status',
        'admin_response',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // العائلة صاحبة البلاغ
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    // الفرد الذي توجد مشكلة في بياناته
    public function member(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'member_id');
    }

    // المواطن مقدم البلاغ
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // الموظف أو المدير الذي راجع البلاغ
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // سجل التعديلات المرتبطة بالبلاغ
    public function logs(): HasMany
    {
        return $this->hasMany(FamilyDataReportLog::class, 'report_id');
    }
}
