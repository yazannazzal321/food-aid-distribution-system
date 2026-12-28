<?php

namespace App\Http\Controllers;

use App\Models\DistributionCycle;
use App\Models\DistributionSelection;
use App\Services\FamilyPriorityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionSelectionController extends Controller
{
    // عرض العائلات المرشحة وقائمة الاختيار المحفوظة
    public function index(
        DistributionCycle $distributionCycle,
        FamilyPriorityService $priorityService
    ) {
        if (!in_array($distributionCycle->status, ['draft', 'active'])) {
            return redirect()
                ->route('distribution-cycles.show', $distributionCycle->id)
                ->with('error', 'لا يمكن مراجعة المستفيدين في هذه الدورة.');
        }

        $selection = $distributionCycle->selection()
            ->with('items')
            ->first();

        $rankedFamilies = $priorityService->getRankedFamilies();

        // العائلات التي سبق توزيعها في الدورة نفسها
        $distributedFamilyIds = $distributionCycle->distributions()
            ->whereIn('status', ['pending', 'received'])
            ->pluck('family_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        // العائلات المحفوظة في قائمة الاختيار
        $selectedFamilyIds = $selection
            ? $selection->items->pluck('family_id')
            ->map(fn($id) => (int) $id)
            ->toArray()
            : [];

        // استبعاد العائلات التي سبق توزيعها
        $availableFamilies = $rankedFamilies
            ->filter(function ($item) use ($distributedFamilyIds) {
                return !in_array(
                    (int) $item['family']->id,
                    $distributedFamilyIds,
                    true
                );
            })
            ->values();

        $selectedCount = count($selectedFamilyIds);

        $remainingPackages = max(
            0,
            (int) $distributionCycle->allocated_packages - $selectedCount
        );

        return view('distribution_selections.index', [
            'distributionCycle' => $distributionCycle,
            'families' => $availableFamilies,
            'selection' => $selection,
            'selectedFamilyIds' => $selectedFamilyIds,
            'selectedCount' => $selectedCount,
            'remainingPackages' => $remainingPackages,
        ]);
    }

    // حفظ اختيارات المستفيدين كمسودة
    public function store(
        Request $request,
        DistributionCycle $distributionCycle,
        FamilyPriorityService $priorityService
    ) {
        if (!in_array($distributionCycle->status, ['draft', 'active'])) {
            return back()->with(
                'error',
                'لا يمكن تعديل قائمة المستفيدين لهذه الدورة.'
            );
        }

        $validated = $request->validate([
            'family_ids' => ['nullable', 'array'],
            'family_ids.*' => ['required', 'integer', 'distinct', 'exists:families,id'],
        ], [
            'family_ids.array' => 'قائمة العائلات غير صالحة.',
            'family_ids.*.distinct' => 'لا يمكن اختيار العائلة نفسها أكثر من مرة.',
            'family_ids.*.exists' => 'إحدى العائلات المحددة غير موجودة.',
        ]);

        $familyIds = array_map(
            'intval',
            $validated['family_ids'] ?? []
        );

        if (count($familyIds) > (int) $distributionCycle->allocated_packages) {
            throw ValidationException::withMessages([
                'family_ids' => 'عدد العائلات المختارة أكبر من عدد الطرود المخصصة للدورة.',
            ]);
        }

        // جلب العائلات المرتبة وبيانات الأولوية
        $rankedFamilies = $priorityService->getRankedFamilies();

        $priorityData = $rankedFamilies->keyBy(
            fn($item) => (int) $item['family']->id
        );

        // التأكد من أن جميع العائلات المختارة نشطة وموجودة في قائمة الأولوية
        foreach ($familyIds as $familyId) {
            if (!$priorityData->has($familyId)) {
                throw ValidationException::withMessages([
                    'family_ids' => 'إحدى العائلات المختارة غير نشطة أو غير متاحة.',
                ]);
            }
        }

        DB::transaction(function () use (
            $distributionCycle,
            $familyIds,
            $priorityData
        ) {
            // قفل الدورة أثناء الحفظ لمنع تعارض العمليات
            $lockedCycle = DistributionCycle::whereKey($distributionCycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedCycle->status, ['draft', 'active'])) {
                throw ValidationException::withMessages([
                    'family_ids' => 'لم تعد هذه الدورة متاحة لتعديل قائمة المستفيدين.',
                ]);
            }

            if (count($familyIds) > (int) $lockedCycle->allocated_packages) {
                throw ValidationException::withMessages([
                    'family_ids' => 'عدد العائلات المختارة يتجاوز الحد المخصص للدورة.',
                ]);
            }

            // منع اختيار عائلة سبق توزيع طرد عليها في الدورة
            $distributedFamilyIds = $lockedCycle->distributions()
                ->whereIn('status', ['pending', 'received'])
                ->pluck('family_id')
                ->map(fn($id) => (int) $id)
                ->toArray();

            if (count(array_intersect($familyIds, $distributedFamilyIds)) > 0) {
                throw ValidationException::withMessages([
                    'family_ids' => 'توجد عائلة مختارة سبق تسجيل عملية توزيع لها في هذه الدورة.',
                ]);
            }

            // إنشاء قائمة الاختيار إذا لم تكن موجودة
            $selection = DistributionSelection::firstOrCreate(
                ['cycle_id' => $lockedCycle->id],
                [
                    'status' => 'draft',
                    'selected_count' => 0,
                ]
            );

            // منع تعديل قائمة معتمدة
            if ($selection->status !== 'draft') {
                throw ValidationException::withMessages([
                    'family_ids' => 'هذه القائمة ليست مسودة، ولا يمكن تعديلها.',
                ]);
            }

            // حذف الاختيارات السابقة واستبدالها بالاختيارات الجديدة
            $selection->items()->delete();

            $items = [];

            foreach ($familyIds as $familyId) {

                $item = $priorityData->get($familyId);

                $needsReview = (bool) $item['needs_review'];

                $items[] = [
                    'family_id' => $familyId,

                    'priority_rank' =>
                    $priorityData->keys()->search($familyId) + 1,

                    'children_count' => $item['children_count'],
                    'elderly_count' => $item['elderly_count'],
                    'adults_count' => $item['adults_count'],
                    'total_members_count' => $item['total_members_count'],
                    'missing_birth_dates' => $item['missing_birth_dates'],

                    'needs_review' => $needsReview ? 1 : 0,

                    'status' => 'selected',

                    // التدقيق الآلي للعائلات
                    'review_status' => $needsReview
                        ? 'pending'
                        : 'reviewed',

                    // تسجيل اجتياز التدقيق الآلي للعائلات السليمة
                    'reviewed_at' => $needsReview ? null : now(),

                    'reviewed_by' => null,

                    'review_notes' => $needsReview
                        ? null
                        : 'اجتازت العائلة التدقيق الآلي بنجاح.',
                ];
            }

            if (!empty($items)) {
                $selection->items()->createMany($items);
            }

            $selection->update([
                'selected_count' => count($familyIds),
            ]);
        });

        return redirect()
            ->route('distribution-cycles.beneficiaries', $distributionCycle->id)
            ->with('success', 'تم حفظ قائمة المستفيدين كمسودة، وإجراء التدقيق الآلي بنجاح.');
    }
}
