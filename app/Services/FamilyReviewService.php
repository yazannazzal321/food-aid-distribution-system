<?php

namespace App\Services;

use App\Models\DistributionSelectionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FamilyReviewService
{
    /**
     * حفظ نتيجة مراجعة عائلة ضمن قائمة المستفيدين.
     */
    public function saveReview(
        int $itemId,
        string $reviewStatus,
        ?string $reviewNotes,
        ?int $userId = null
    ): DistributionSelectionItem {

        if (!in_array($reviewStatus, [
            'reviewed',
            'requires_update',
        ], true)) {
            throw ValidationException::withMessages([
                'review_status' => 'حالة المراجعة المحددة غير صالحة.',
            ]);
        }

        return DB::transaction(function () use (
            $itemId,
            $reviewStatus,
            $reviewNotes,
            $userId
        ) {

            $item = DistributionSelectionItem::whereKey($itemId)
                ->lockForUpdate()
                ->firstOrFail();

            $selection = $item->selection()
                ->lockForUpdate()
                ->firstOrFail();

            if ($selection->status !== 'draft') {
                throw ValidationException::withMessages([
                    'review_status' => 'يمكن مراجعة بيانات العائلات أثناء وجود القائمة في حالة المسودة فقط.',
                ]);
            }

            if (
                $reviewStatus === 'requires_update'
                && trim((string) $reviewNotes) === ''
            ) {
                throw ValidationException::withMessages([
                    'review_notes' => 'يجب كتابة ملاحظة توضح البيانات التي تحتاج إلى تحديث.',
                ]);
            }

            $item->update([
                'review_status' => $reviewStatus,
                'reviewed_by' => $userId,
                'reviewed_at' => now(),
                'review_notes' => $reviewNotes,
            ]);

            return $item->fresh([
                'family.members',
                'reviewedBy',
            ]);
        });
    }
}
