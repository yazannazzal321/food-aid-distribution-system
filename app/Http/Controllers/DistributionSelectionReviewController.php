<?php

namespace App\Http\Controllers;

use App\Models\DistributionCycle;
use App\Models\DistributionSelection;
use App\Services\DistributionSelectionWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DistributionSelectionReviewController extends Controller
{
    // عرض صفحة مراجعة المستفيدين
    public function show(DistributionCycle $distributionCycle)
    {
        $selection = DistributionSelection::with([
            'items.family.members',
            'history.actionBy',
            'createdBy',
            'approvedBy',
        ])
            ->where('cycle_id', $distributionCycle->id)
            ->firstOrFail();

        return view('distribution_selections.review', [
            'distributionCycle' => $distributionCycle,
            'selection' => $selection,
        ]);
    }

    // إرسال القائمة للمراجعة
    public function submit(
        DistributionCycle $distributionCycle,
        DistributionSelectionWorkflowService $workflow
    ) {
        $selection = DistributionSelection::where(
            'cycle_id',
            $distributionCycle->id
        )->firstOrFail();

        $workflow->submitForReview(
            $selection->id,
            Auth::id()
        );

        return redirect()
            ->route('distribution-cycles.beneficiaries.review', $distributionCycle->id)
            ->with('success', 'تم إرسال القائمة للمراجعة بنجاح.');
    }

    // اعتماد القائمة
    public function approve(
        DistributionCycle $distributionCycle,
        DistributionSelectionWorkflowService $workflow
    ) {
        $selection = DistributionSelection::where(
            'cycle_id',
            $distributionCycle->id
        )->firstOrFail();

        $workflow->approve(
            $selection->id,
            Auth::id()
        );

        return redirect()
            ->route('distribution-cycles.beneficiaries.review', $distributionCycle->id)
            ->with('success', 'تم اعتماد قائمة المستفيدين بنجاح.');
    }

    // إلغاء الاعتماد وإعادة القائمة للمسودة
    public function revoke(
        Request $request,
        DistributionCycle $distributionCycle,
        DistributionSelectionWorkflowService $workflow
    ) {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'reason.required' => 'يجب إدخال سبب إلغاء الاعتماد.',
            'reason.min' => 'يجب أن يكون سبب الإلغاء 5 أحرف على الأقل.',
        ]);

        $selection = DistributionSelection::where(
            'cycle_id',
            $distributionCycle->id
        )->firstOrFail();

        $workflow->revokeApproval(
            $selection->id,
            Auth::id(),
            $validated['reason']
        );

        return redirect()
            ->route('distribution-cycles.beneficiaries.review', $distributionCycle->id)
            ->with('success', 'تم إلغاء الاعتماد وإعادة القائمة إلى المسودة.');
    }
}
