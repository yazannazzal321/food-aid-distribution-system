<?php

namespace App\Services;

use App\Models\DistributionSelection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionSelectionWorkflowService
{
    // التحقق من مراجعة العائلات التي لديها مشاكل فعلية
    private function validateFamilyReviews(
        DistributionSelection $selection
    ): void {

        $hasUnreviewedFamilies = $selection->items()
            ->where('needs_review', 1)
            ->where('review_status', '!=', 'reviewed')
            ->exists();

        if ($hasUnreviewedFamilies) {
            throw ValidationException::withMessages([
                'selection' => 'لا يمكن متابعة العملية قبل مراجعة جميع العائلات التي لديها مشاكل في البيانات.',
            ]);
        }
    }

    // إرسال القائمة للمراجعة
    public function submitForReview(
        int $selectionId,
        ?int $userId = null
    ): DistributionSelection {

        return DB::transaction(function () use ($selectionId, $userId) {

            $selection = DistributionSelection::whereKey($selectionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($selection->status !== 'draft') {
                throw ValidationException::withMessages([
                    'selection' => 'يمكن إرسال القوائم المسودة فقط للمراجعة.',
                ]);
            }

            if ($selection->items()->count() === 0) {
                throw ValidationException::withMessages([
                    'selection' => 'لا يمكن إرسال قائمة فارغة للمراجعة.',
                ]);
            }

            $this->validateFamilyReviews($selection);

            $selection->update([
                'status' => 'pending_review',
            ]);

            $selection->history()->create([
                'action' => 'submitted_for_review',
                'action_by' => $userId,
                'reason' => null,
                'notes' => 'تم إرسال قائمة المستفيدين للمراجعة.',
            ]);

            return $selection->fresh(['items', 'history']);
        });
    }

    // اعتماد القائمة
    public function approve(
        int $selectionId,
        ?int $userId = null
    ): DistributionSelection {

        return DB::transaction(function () use ($selectionId, $userId) {

            $selection = DistributionSelection::whereKey($selectionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($selection->status !== 'pending_review') {
                throw ValidationException::withMessages([
                    'selection' => 'يجب أن تكون القائمة قيد المراجعة قبل اعتمادها.',
                ]);
            }

            if ($selection->items()->count() === 0) {
                throw ValidationException::withMessages([
                    'selection' => 'لا يمكن اعتماد قائمة فارغة.',
                ]);
            }

            $this->validateFamilyReviews($selection);

            $selection->update([
                'status' => 'approved',
                'approved_by' => $userId,
                'approved_at' => now(),
            ]);

            $selection->history()->create([
                'action' => 'approved',
                'action_by' => $userId,
                'reason' => null,
                'notes' => 'تم اعتماد قائمة المستفيدين.',
            ]);

            return $selection->fresh(['items', 'history']);
        });
    }

    // إلغاء الاعتماد وإعادة القائمة إلى المسودة
    public function revokeApproval(
        int $selectionId,
        int $userId,
        string $reason
    ): DistributionSelection {

        return DB::transaction(function () use (
            $selectionId,
            $userId,
            $reason
        ) {

            $selection = DistributionSelection::whereKey($selectionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($selection->status !== 'approved') {
                throw ValidationException::withMessages([
                    'selection' => 'يمكن إلغاء اعتماد القوائم المعتمدة فقط.',
                ]);
            }

            if (trim($reason) === '') {
                throw ValidationException::withMessages([
                    'reason' => 'يجب إدخال سبب إلغاء الاعتماد.',
                ]);
            }

            // منع إعادة القائمة للمسودة بعد بدء التوزيع
            $hasDistributions = $selection->cycle
                ->distributions()
                ->whereIn('status', ['pending', 'received'])
                ->exists();

            if ($hasDistributions) {
                throw ValidationException::withMessages([
                    'selection' => 'لا يمكن إلغاء الاعتماد بعد بدء عمليات التوزيع.',
                ]);
            }

            $selection->update([
                'status' => 'draft',
                'approved_by' => null,
                'approved_at' => null,
            ]);

            $selection->history()->create([
                'action' => 'approval_revoked',
                'action_by' => $userId,
                'reason' => $reason,
                'notes' => 'تم إلغاء الاعتماد وإعادة القائمة إلى المسودة.',
            ]);

            return $selection->fresh(['items', 'history']);
        });
    }
}
