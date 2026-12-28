<?php

namespace App\Http\Controllers;

use App\Models\DistributionCycle;
use App\Models\DistributionSelectionItem;
use App\Services\FamilyReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FamilyReviewController extends Controller
{
    /**
     * عرض تفاصيل العائلة للمراجعة.
     */
    public function show(
        DistributionCycle $distributionCycle,
        DistributionSelectionItem $item
    ) {
        $selection = $item->selection;

        abort_unless(
            $selection && (int) $selection->cycle_id === (int) $distributionCycle->id,
            404
        );

        $item->load([
            'family.members',
            'reviewedBy',
        ]);

        return view('distribution_selections.family_review', [
            'distributionCycle' => $distributionCycle,
            'item' => $item,
        ]);
    }

    /**
     * حفظ نتيجة مراجعة العائلة.
     */
    public function store(
        Request $request,
        DistributionCycle $distributionCycle,
        DistributionSelectionItem $item,
        FamilyReviewService $reviewService
    ) {
        $selection = $item->selection;

        abort_unless(
            $selection && (int) $selection->cycle_id === (int) $distributionCycle->id,
            404
        );

        $validated = $request->validate([
            'review_status' => [
                'required',
                'in:reviewed,requires_update',
            ],
            'review_notes' => [
                'nullable',
                'string',
                'max:2000',
                'required_if:review_status,requires_update',
            ],
        ], [
            'review_status.required' => 'يرجى تحديد نتيجة المراجعة.',
            'review_status.in' => 'نتيجة المراجعة غير صالحة.',
            'review_notes.required_if' => 'يرجى كتابة ملاحظة توضح البيانات التي تحتاج إلى تحديث.',
            'review_notes.max' => 'الملاحظة يجب ألا تتجاوز 2000 حرف.',
        ]);

        $reviewService->saveReview(
            $item->id,
            $validated['review_status'],
            $validated['review_notes'] ?? null,
            Auth::id()
        );

        return redirect()
            ->route('distribution-cycles.beneficiaries.review', $distributionCycle->id)
            ->with('success', 'تم حفظ نتيجة مراجعة العائلة بنجاح.');
    }
}
