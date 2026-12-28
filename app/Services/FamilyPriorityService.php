<?php

namespace App\Services;

use App\Models\Family;
use Illuminate\Support\Collection;

class FamilyPriorityService
{
    /**
     * ترتيب العائلات النشطة حسب معايير الأولوية.
     *
     * 1. عدد الأطفال تنازلياً.
     * 2. عدد كبار السن تنازلياً.
     * 3. إجمالي أفراد الأسرة تنازلياً.
     */
    public function getRankedFamilies(): Collection
    {
        $families = Family::with('members')
            ->where('status', 'active')
            ->get();

        return $families
            ->map(function (Family $family) {

                $members = $family->members;

                $missingBirthDates = $members
                    ->whereNull('birth_date')
                    ->count();

                return [
                    'family' => $family,
                    'children_count' => $family->children_count,
                    'elderly_count' => $family->elderly_count,
                    'adults_count' => $family->adults_count,
                    'total_members_count' => $family->total_members_count,
                    'missing_birth_dates' => $missingBirthDates,
                    'needs_review' => $missingBirthDates > 0
                        || (int) $family->members_count !== $family->total_members_count,
                ];
            })
            ->sort(function ($a, $b) {

                // الأطفال أولاً
                $comparison = $b['children_count'] <=> $a['children_count'];

                if ($comparison !== 0) {
                    return $comparison;
                }

                // ثم كبار السن
                $comparison = $b['elderly_count'] <=> $a['elderly_count'];

                if ($comparison !== 0) {
                    return $comparison;
                }

                // ثم إجمالي أفراد الأسرة
                $comparison = $b['total_members_count'] <=> $a['total_members_count'];

                if ($comparison !== 0) {
                    return $comparison;
                }

                // ترتيب ثابت عند تساوي الأولوية
                return $a['family']->id <=> $b['family']->id;
            })
            ->values();
    }
}
