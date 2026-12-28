<?php

namespace App\Services;

use App\Models\Family;
use App\Models\FamilyValidationIssue;
use App\Models\FamilyValidationIssueLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FamilyValidationResolutionService
{
    /**
     * معالجة المشكلة بعد التأكد من اختفائها.
     */
    public function resolve(
        int $issueId,
        string $resolutionNotes,
        ?int $userId = null
    ): FamilyValidationIssue {

        return DB::transaction(function () use (
            $issueId,
            $resolutionNotes,
            $userId
        ) {

            $issue = FamilyValidationIssue::query()
                ->lockForUpdate()
                ->findOrFail($issueId);

            if ($issue->status !== 'open') {
                throw ValidationException::withMessages([
                    'issue' => 'هذه المشكلة ليست مفتوحة.',
                ]);
            }

            if (trim($resolutionNotes) === '') {
                throw ValidationException::withMessages([
                    'resolution_notes' => 'يجب كتابة سبب معالجة المشكلة.',
                ]);
            }

            $family = Family::with('members')
                ->findOrFail($issue->family_id);

            // إعادة فحص بيانات العائلة.
            $validationService = app(FamilyDataValidationService::class);

            $result = $validationService->validateFamily($family);

            // التأكد من اختفاء المشكلة نفسها.
            $stillExists = collect($result['issues'])->contains(
                function ($currentIssue) use ($issue) {
                    return $currentIssue['code'] === $issue->issue_code
                        && ($currentIssue['family_member_id'] ?? null)
                        == $issue->family_member_id;
                }
            );

            if ($stillExists) {
                throw ValidationException::withMessages([
                    'issue' => 'لا يمكن إغلاق المشكلة لأن البيانات ما زالت تحتاج إلى تصحيح.',
                ]);
            }

            // حفظ حالة الحل.
            $issue->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolved_by' => $userId,
                'resolution_notes' => $resolutionNotes,
            ]);

            // تسجيل الحدث في سجل التدقيق.
            FamilyValidationIssueLog::create([
                'issue_id' => $issue->id,
                'family_id' => $issue->family_id,
                'family_member_id' => $issue->family_member_id,
                'action' => 'manually_resolved',
                'old_status' => 'open',
                'new_status' => 'resolved',
                'action_by' => $userId,
                'notes' => $resolutionNotes,
                'created_at' => now(),
            ]);

            return $issue->fresh([
                'family',
                'familyMember',
                'resolvedBy',
            ]);
        });
    }
}
