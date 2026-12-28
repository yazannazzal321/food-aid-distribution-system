<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    protected $table = 'family_members';

    public $timestamps = false;

    protected $fillable = [
        'family_id',
        'full_name',
        'national_id',
        'relationship',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }
}
