<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Family extends Model
{
    protected $table = 'families';

    const UPDATED_AT = null;

    protected $fillable = [
        'family_number',
        'head_of_family',
        'head_national_id',
        'address',
        '   _count',
        'status',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class, 'family_id');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'family_id');
    }

    // عدد الأطفال: أقل من 18 سنة
    public function getChildrenCountAttribute(): int
    {
        return $this->members->filter(function ($member) {
            if (!$member->birth_date) {
                return false;
            }

            $age = $member->birth_date->age;

            return !$member->birth_date->isFuture()
                && $age < 18;
        })->count();
    }

    // عدد كبار السن: 60 سنة فأكثر
    public function getElderlyCountAttribute(): int
    {
        return $this->members->filter(function ($member) {
            if (!$member->birth_date) {
                return false;
            }

            $age = $member->birth_date->age;

            return !$member->birth_date->isFuture()
                && $age >= 60;
        })->count();
    }

    // عدد البالغين: من 18 إلى أقل من 60 سنة
    public function getAdultsCountAttribute(): int
    {
        return $this->members->filter(function ($member) {
            if (!$member->birth_date) {
                return false;
            }

            $age = $member->birth_date->age;

            return !$member->birth_date->isFuture()
                && $age >= 18
                && $age < 60;
        })->count();
    }

    // إجمالي أفراد الأسرة
    public function getTotalMembersCountAttribute(): int
    {
        return $this->members->count();
    }

    public function citizenAccount(): HasOne
    {
        return $this->hasOne(
            User::class,
            'national_id',
            'head_national_id'
        )->where('role', 'citizen');
    }
}
