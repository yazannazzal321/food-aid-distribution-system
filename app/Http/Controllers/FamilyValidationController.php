<?php

namespace App\Http\Controllers;

use App\Models\FamilyValidationIssue;
use App\Models\FamilyValidationIssueLog;
use App\Services\FamilyDataValidationService;
use App\Services\FamilyValidationResolutionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FamilyValidationController extends Controller
{
    /**
     * عرض لوحة التدقيق الذكي.
     */
    public function index(
        Request $request,
        FamilyDataValidationService $validationService
    ) {
        $results = $validationService->validateAllFamilies(true);

        $statistics = $validationService->getStatistics($results);

        $issuesQuery = FamilyValidationIssue::with([
            'family',
            'familyMember',
            'resolvedBy',
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $issuesQuery->whereHas('family', function ($query) use ($search) {
                $query->where('family_number', 'like', "%{$search}%")
                    ->orWhere('head_of_family', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('severity'), ['error', 'warning'], true)) {
            $issuesQuery->where('severity', $request->input('severity'));
        }

        if (in_array($request->input('status'), ['open', 'resolved', 'ignored'], true)) {
            $issuesQuery->where('status', $request->input('status'));
        }

        $issues = $issuesQuery
            ->orderByRaw("CASE WHEN severity = 'error' THEN 1 ELSE 2 END")
            ->orderBy('detected_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $issueStatistics = [
            'open' => FamilyValidationIssue::where('status', 'open')->count(),

            'resolved' => FamilyValidationIssue::where('status', 'resolved')->count(),

            'ignored' => FamilyValidationIssue::where('status', 'ignored')->count(),

            'errors' => FamilyValidationIssue::where('status', 'open')
                ->where('severity', 'error')
                ->count(),

            'warnings' => FamilyValidationIssue::where('status', 'open')
                ->where('severity', 'warning')
                ->count(),
        ];

        return view('family_validation.index', [
            'statistics' => $statistics,
            'issueStatistics' => $issueStatistics,
            'issues' => $issues,
        ]);
    }

    /**
     * عرض سجل أحداث التدقيق.
     */
    public function auditHistory(Request $request)
    {
        $logsQuery = FamilyValidationIssueLog::with([
            'family',
            'familyMember',
            'issue',
            'actionBy',
        ]);

        // البحث برقم العائلة أو اسم رب الأسرة.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $logsQuery->whereHas('family', function ($query) use ($search) {
                $query->where('family_number', 'like', "%{$search}%")
                    ->orWhere('head_of_family', 'like', "%{$search}%");
            });
        }

        // تصفية حسب نوع الحدث.
        $allowedActions = [
            'detected',
            'updated',
            'auto_resolved',
            'manually_resolved',
        ];

        if (in_array($request->input('action'), $allowedActions, true)) {
            $logsQuery->where('action', $request->input('action'));
        }

        $logs = $logsQuery
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $statistics = [
            'total' => FamilyValidationIssueLog::count(),

            'detected' => FamilyValidationIssueLog::where('action', 'detected')->count(),

            'updated' => FamilyValidationIssueLog::where('action', 'updated')->count(),

            'auto_resolved' => FamilyValidationIssueLog::where('action', 'auto_resolved')->count(),

            'manually_resolved' => FamilyValidationIssueLog::where('action', 'manually_resolved')->count(),
        ];

        return view('family_validation.audit_history', [
            'logs' => $logs,
            'statistics' => $statistics,
        ]);
    }

    /**
     * تنفيذ الفحص وحفظ النتائج.
     */
    public function scan(FamilyDataValidationService $validationService)
    {
        $results = $validationService->validateAndSaveAllFamilies(true);

        $statistics = $validationService->getStatistics($results);

        return redirect()
            ->route('family-validation.index')
            ->with('success', 'اكتمل فحص العائلات بنجاح. تم فحص ' .
                $statistics['total'] . ' عائلة واكتشاف ' .
                $statistics['total_issues'] . ' مشكلة.');
    }

    /**
     * معالجة مشكلة بعد التأكد من اختفائها.
     */
    public function resolve(
        Request $request,
        FamilyValidationIssue $issue,
        FamilyValidationResolutionService $resolutionService
    ) {
        $validated = $request->validate([
            'resolution_notes' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ], [
            'resolution_notes.required' => 'يجب كتابة سبب معالجة المشكلة.',
            'resolution_notes.min' => 'يجب أن يكون سبب المعالجة 5 أحرف على الأقل.',
            'resolution_notes.max' => 'سبب المعالجة طويل جداً.',
        ]);

        $resolutionService->resolve(
            $issue->id,
            $validated['resolution_notes'],
            Auth::id()
        );

        return redirect()
            ->route('family-validation.index')
            ->with('success', 'تمت معالجة المشكلة وتسجيلها بنجاح.');
    }
}
