<?php

namespace App\Services;

use App\Models\Family;
use App\Models\FamilyValidationIssue;
use App\Models\FamilyValidationIssueLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FamilyDataValidationService
{
    /**
     * فحص جميع العائلات أو العائلات النشطة فقط.
     * هذه العملية للقراءة فقط ولا تعدل قاعدة البيانات.
     */
    public function validateAllFamilies(bool $activeOnly = false): Collection
    {
        $query = Family::with('members');

        if ($activeOnly) {
            $query->where('status', 'active');
        }

        return $query->orderBy('id')
            ->get()
            ->map(fn(Family $family) => $this->validateFamily($family));
    }

    /**
     * فحص جميع العائلات وحفظ نتائج الفحص.
     */
    public function validateAndSaveAllFamilies(bool $activeOnly = false): Collection
    {
        $results = $this->validateAllFamilies($activeOnly);

        foreach ($results as $result) {
            $this->syncFamilyIssues($result);
        }

        return $results;
    }

    /**
     * فحص عائلة واحدة.
     */
    public function validateFamily(Family $family): array
    {
        $issues = [];
        $members = $family->members;

        // 1. التحقق من عدد أفراد العائلة.
        $actualCount = $members->count();
        $registeredCount = (int) $family->members_count;

        if ($actualCount !== $registeredCount) {
            $issues[] = $this->issue(
                'members_count_mismatch',
                'error',
                'اختلاف عدد أفراد العائلة',
                "العدد المسجل: {$registeredCount}، العدد الفعلي: {$actualCount}."
            );
        }

        // 2. التحقق من أسماء أفراد العائلة.
        foreach ($members as $member) {
            if (trim((string) $member->full_name) === '') {
                $issues[] = $this->issue(
                    'missing_member_name',
                    'error',
                    'اسم فرد العائلة ناقص',
                    "رقم سجل الفرد: {$member->id}.",
                    $member->id
                );
            }
        }

        // 3. التحقق من تواريخ الميلاد.
        foreach ($members as $member) {
            if (!$member->birth_date) {
                $issues[] = $this->issue(
                    'missing_birth_date',
                    'warning',
                    'تاريخ الميلاد غير مسجل',
                    "الفرد: {$member->full_name}.",
                    $member->id
                );

                continue;
            }

            if ($member->birth_date->isFuture()) {
                $issues[] = $this->issue(
                    'future_birth_date',
                    'error',
                    'تاريخ الميلاد في المستقبل',
                    "الفرد: {$member->full_name}.",
                    $member->id
                );
            }
        }

        // 4. التحقق من أرقام الهوية المكررة داخل العائلة.
        $duplicateNationalIds = $members
            ->filter(
                fn($member) =>
                trim((string) $member->national_id) !== ''
            )
            ->groupBy(
                fn($member) =>
                trim((string) $member->national_id)
            )
            ->filter(fn($group) => $group->count() > 1);

        foreach ($duplicateNationalIds as $group) {
            foreach ($group as $member) {
                $issues[] = $this->issue(
                    'duplicate_national_id',
                    'error',
                    'رقم هوية مكرر داخل العائلة',
                    'رقم هوية هذا الفرد مكرر لدى فرد آخر في العائلة.',
                    $member->id
                );
            }
        }

        // 5. التحقق من رقم هوية رب الأسرة.
        if (trim((string) $family->head_national_id) === '') {
            $issues[] = $this->issue(
                'missing_head_national_id',
                'warning',
                'رقم هوية رب الأسرة غير مسجل',
                'يجب التحقق من رقم هوية رب الأسرة.'
            );
        }

        // 6. التحقق من اسم رب الأسرة.
        if (trim((string) $family->head_of_family) === '') {
            $issues[] = $this->issue(
                'missing_head_name',
                'error',
                'اسم رب الأسرة غير مسجل',
                'يجب إدخال اسم رب الأسرة.'
            );
        }

        // 7. التحقق من عنوان العائلة.
        if (trim((string) $family->address) === '') {
            $issues[] = $this->issue(
                'missing_address',
                'warning',
                'عنوان العائلة غير مسجل',
                'يجب استكمال عنوان العائلة.'
            );
        }

        // 8. تحديد التصنيف النهائي.
        $hasErrors = collect($issues)->contains(
            fn($issue) => $issue['severity'] === 'error'
        );

        $hasWarnings = !empty($issues);

        if ($hasErrors) {
            $status = 'requires_admin';
        } elseif ($hasWarnings) {
            $status = 'needs_completion';
        } else {
            $status = 'complete';
        }

        return [
            'family_id' => $family->id,
            'family_number' => $family->family_number,
            'head_of_family' => $family->head_of_family,
            'registered_members' => $registeredCount,
            'actual_members' => $actualCount,
            'issues_count' => count($issues),
            'errors_count' => collect($issues)
                ->where('severity', 'error')
                ->count(),
            'warnings_count' => collect($issues)
                ->where('severity', 'warning')
                ->count(),
            'status' => $status,
            'issues' => $issues,
        ];
    }

    /**
     * مزامنة مشكلات العائلة مع قاعدة البيانات.
     */
    private function syncFamilyIssues(array $result): void
    {
        DB::transaction(function () use ($result) {

            $familyId = $result['family_id'];

            $existingIssues = FamilyValidationIssue::where(
                'family_id',
                $familyId
            )
                ->where('status', 'open')
                ->lockForUpdate()
                ->get();

            $existingByKey = $existingIssues->groupBy(
                fn($item) => $this->issueKey(
                    $item->issue_code,
                    $item->family_member_id
                )
            );

            $currentKeys = [];

            foreach ($result['issues'] as $issue) {

                $memberId = $issue['family_member_id'] ?? null;

                $key = $this->issueKey(
                    $issue['code'],
                    $memberId
                );

                $currentKeys[] = $key;

                $existing = $existingByKey->get($key)?->first();

                // المشكلة موجودة مسبقاً.
                if ($existing) {

                    $changes = [];

                    if ($existing->severity !== $issue['severity']) {
                        $changes['severity'] = $issue['severity'];
                    }

                    if ($existing->title !== $issue['title']) {
                        $changes['title'] = $issue['title'];
                    }

                    if ($existing->description !== $issue['description']) {
                        $changes['description'] = $issue['description'];
                    }

                    // نسجل التحديث فقط عند وجود تغيير حقيقي.
                    if (!empty($changes)) {

                        $oldValues = [
                            'severity' => $existing->severity,
                            'title' => $existing->title,
                            'description' => $existing->description,
                        ];

                        $existing->update($changes);

                        $this->writeLog(
                            $existing,
                            'updated',
                            'open',
                            'open',
                            'تم تحديث تفاصيل المشكلة أثناء الفحص الآلي. ' .
                                'القيم السابقة: ' .
                                json_encode(
                                    $oldValues,
                                    JSON_UNESCAPED_UNICODE
                                )
                        );
                    }

                    // لا نغير detected_at عند إعادة الفحص.
                    continue;
                }

                // مشكلة جديدة.
                $newIssue = FamilyValidationIssue::create([
                    'family_id' => $familyId,
                    'family_member_id' => $memberId,
                    'issue_code' => $issue['code'],
                    'severity' => $issue['severity'],
                    'title' => $issue['title'],
                    'description' => $issue['description'],
                    'status' => 'open',
                    'detected_at' => now(),
                ]);

                $this->writeLog(
                    $newIssue,
                    'detected',
                    null,
                    'open',
                    'تم اكتشاف المشكلة أثناء الفحص الآلي.'
                );
            }

            // حل المشكلات التي اختفت من نتائج الفحص.
            foreach ($existingIssues as $existing) {

                $key = $this->issueKey(
                    $existing->issue_code,
                    $existing->family_member_id
                );

                if (!in_array($key, $currentKeys, true)) {

                    $existing->update([
                        'status' => 'resolved',
                        'resolved_at' => now(),
                        'resolved_by' => null,
                        'resolution_notes' =>
                        'تم حل المشكلة تلقائياً بعد اختفائها من نتائج الفحص.',
                    ]);

                    $this->writeLog(
                        $existing,
                        'auto_resolved',
                        'open',
                        'resolved',
                        'اختفت المشكلة بعد تصحيح البيانات وإعادة الفحص.'
                    );
                }
            }
        });
    }

    /**
     * تسجيل حدث في سجل التدقيق.
     */
    private function writeLog(
        FamilyValidationIssue $issue,
        string $action,
        ?string $oldStatus,
        ?string $newStatus,
        ?string $notes = null
    ): void {

        FamilyValidationIssueLog::create([
            'issue_id' => $issue->id,
            'family_id' => $issue->family_id,
            'family_member_id' => $issue->family_member_id,
            'action' => $action,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'action_by' => null,
            'notes' => $notes,
            'created_at' => now(),
        ]);
    }

    /**
     * إنشاء مفتاح يميز المشكلة حسب رمزها والفرد المرتبط بها.
     */
    private function issueKey(string $code, ?int $memberId): string
    {
        return $code . ':' . ($memberId ?? 'family');
    }

    /**
     * إنشاء وصف موحد للمشكلة.
     */
    private function issue(
        string $code,
        string $severity,
        string $title,
        string $description,
        ?int $familyMemberId = null
    ): array {
        return [
            'code' => $code,
            'severity' => $severity,
            'title' => $title,
            'description' => $description,
            'family_member_id' => $familyMemberId,
        ];
    }

    /**
     * إحصائيات نتائج الفحص.
     */
    public function getStatistics(Collection $results): array
    {
        return [
            'total' => $results->count(),

            'complete' => $results
                ->where('status', 'complete')
                ->count(),

            'needs_completion' => $results
                ->where('status', 'needs_completion')
                ->count(),

            'requires_admin' => $results
                ->where('status', 'requires_admin')
                ->count(),

            'total_issues' => $results->sum('issues_count'),

            'total_errors' => $results->sum('errors_count'),

            'total_warnings' => $results->sum('warnings_count'),
        ];
    }
}
