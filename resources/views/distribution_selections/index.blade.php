
@extends('layouts.app')

@section('title', 'اختيار المستفيدين')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">اختيار المستفيدين</h2>
            <p class="text-muted mb-0">
                مراجعة العائلات وترتيبها حسب معايير الأولوية.
            </p>
        </div>

        <a href="{{ route('distribution-cycles.show', $distributionCycle->id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-right me-1"></i>
            العودة إلى الدورة
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>تعذر حفظ الاختيارات:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $distributedCount = $distributionCycle->distributions()
            ->whereIn('status', ['pending', 'received'])
            ->count();

        $maxSelection = max(
            0,
            (int) $distributionCycle->allocated_packages - $distributedCount
        );

        $selectedFamilyIds = $selectedFamilyIds ?? [];

        $selectedFamilyIds = array_map(
            'intval',
            $selectedFamilyIds
        );

        $canEdit = !$selection || $selection->status === 'draft';

        $currentSelectedCount = count($selectedFamilyIds);
    @endphp

    <!-- Cycle Information -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                معلومات دورة التوزيع
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="text-muted mb-1">رقم الدورة</div>
                    <h5>#{{ $distributionCycle->id }}</h5>
                </div>

                <div class="col-md-3">
                    <div class="text-muted mb-1">اسم الدورة</div>
                    <h5>{{ $distributionCycle->cycle_name }}</h5>
                </div>

                <div class="col-md-3">
                    <div class="text-muted mb-1">الطرود المخصصة</div>
                    <h5>
                        {{ number_format($distributionCycle->allocated_packages) }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <div class="text-muted mb-1">الطرود المتبقية للاختيار</div>
                    <h5 class="text-primary" id="remainingPackages">
                        {{ max(0, $maxSelection - $currentSelectedCount) }}
                    </h5>
                </div>

            </div>

            <hr>

            <div class="d-flex flex-wrap justify-content-between gap-3">

                <div>
                    <span class="text-muted">عمليات التوزيع المسجلة:</span>
                    <strong>{{ $distributedCount }}</strong>
                </div>

                <div>
                    <span class="text-muted">العائلات المختارة:</span>
                    <strong id="headerSelectedCount">
                        {{ $currentSelectedCount }}
                    </strong>
                </div>

                <div>
                    <span class="text-muted">العائلات المتاحة:</span>
                    <strong>{{ $families->count() }}</strong>
                </div>

                <div>
                    <span class="text-muted">الطرد الغذائي:</span>
                    <strong>
                        {{ $distributionCycle->package->package_name ?? 'غير محدد' }}
                    </strong>
                </div>

            </div>

        </div>
    </div>

    <!-- Priority Rules -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <h6 class="fw-bold mb-3">
                معايير ترتيب الأولوية
            </h6>

            <div class="row g-3">

                <div class="col-md-4">
                    <i class="fas fa-child text-primary me-2"></i>
                    عدد الأطفال (أقل من 18 سنة).
                </div>

                <div class="col-md-4">
                    <i class="fas fa-user-clock text-primary me-2"></i>
                    عدد كبار السن (60 سنة فأكثر).
                </div>

                <div class="col-md-4">
                    <i class="fas fa-users text-primary me-2"></i>
                    إجمالي أفراد الأسرة.
                </div>

            </div>

            <hr>

            <small class="text-muted">
                يتم ترتيب العائلات تلقائيًا، مع إمكانية مراجعة البيانات قبل اعتماد أي مستفيد.
            </small>

        </div>
    </div>

    <!-- Selection Form -->
    <form
        method="POST"
        action="{{ route('distribution-cycles.beneficiaries.store', $distributionCycle->id) }}"
        id="beneficiaryForm">

        @csrf

        <!-- Selection Summary -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <div class="row align-items-center g-3">

                    <div class="col-md-4">

                        <div class="text-muted mb-1">
                            العائلات المختارة حاليًا
                        </div>

                        <h4 class="fw-bold mb-0">
                            <span id="selectedCount">
                                {{ $currentSelectedCount }}
                            </span>

                            /

                            {{ $maxSelection }}

                            <small class="text-muted fs-6">
                                عائلة
                            </small>
                        </h4>

                    </div>

                    <div class="col-md-8">

                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted">نسبة الاختيار</small>

                            <small class="fw-bold" id="selectionPercentage">
                                0%
                            </small>
                        </div>

                        <div class="progress" style="height: 10px;">

                            <div
                                class="progress-bar bg-primary"
                                id="selectionProgress"
                                role="progressbar"
                                style="width: 0%;">
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Bulk Selection Tools -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <h5 class="fw-bold mb-3">
                    <i class="fas fa-magic text-primary me-2"></i>
                    أدوات اختيار المستفيدين
                </h5>

                <div class="d-flex flex-wrap gap-2 mb-3">

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="autoSelectBtn"
                        {{ !$canEdit ? 'disabled' : '' }}>

                        <i class="fas fa-bolt me-1"></i>
                        اختيار تلقائي حسب الأولوية

                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-primary bulk-select"
                        data-limit="50"
                        {{ !$canEdit ? 'disabled' : '' }}>
                        أول 50
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-primary bulk-select"
                        data-limit="100"
                        {{ !$canEdit ? 'disabled' : '' }}>
                        أول 100
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-primary bulk-select"
                        data-limit="500"
                        {{ !$canEdit ? 'disabled' : '' }}>
                        أول 500
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="clearSelectionBtn"
                        {{ !$canEdit ? 'disabled' : '' }}>

                        إلغاء جميع الاختيارات

                    </button>

                </div>

                <div class="row g-3">

                    <div class="col-md-8">

                        <input
                            type="text"
                            id="familySearch"
                            class="form-control"
                            placeholder="ابحث باسم رب الأسرة أو رقم العائلة...">

                    </div>

                    <div class="col-md-4">

                        <select id="reviewFilter" class="form-select">

                            <option value="all">
                                جميع العائلات
                            </option>

                            <option value="review">
                                العائلات التي تحتاج مراجعة
                            </option>

                            <option value="complete">
                                العائلات المكتملة
                            </option>

                        </select>

                    </div>

                </div>

                <small class="text-muted d-block mt-3">
                    الاختيار التلقائي يعتمد على ترتيب الأولوية، ويمكنك تعديل النتائج يدويًا قبل الحفظ.
                </small>

            </div>
        </div>

        <!-- Families Table -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">
                    العائلات المرشحة للاستفادة
                </h5>

            </div>

            <div class="card-body">

                @if($families->isEmpty())

                    <div class="text-center py-5">

                        <i class="fas fa-users fa-3x text-muted mb-3"></i>

                        <h5>لا توجد عائلات متاحة للاختيار</h5>

                        <p class="text-muted mb-0">
                            جميع العائلات النشطة قد تكون مسجلة مسبقًا في هذه الدورة.
                        </p>

                    </div>

                @else

                    <div class="table-responsive">

                        <table class="table table-hover align-middle text-center">

                            <thead class="table-light">

                                <tr>
                                    <th>الترتيب</th>
                                    <th>اختيار</th>
                                    <th>رقم العائلة</th>
                                    <th>رب الأسرة</th>
                                    <th>الأطفال</th>
                                    <th>كبار السن</th>
                                    <th>البالغون</th>
                                    <th>الإجمالي</th>
                                    <th>حالة البيانات</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($families as $index => $item)

                                    @php
                                        $family = $item['family'];

                                        $isChecked = in_array(
                                            (int) $family->id,
                                            $selectedFamilyIds,
                                            true
                                        );
                                    @endphp

                                    <tr
                                        class="family-row"
                                        data-family-name="{{ $family->head_of_family }}"
                                        data-family-number="{{ $family->family_number }}"
                                        data-review="{{ $item['needs_review'] ? '1' : '0' }}">

                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $index + 1 }}
                                            </span>
                                        </td>

                                        <td>

                                            <input
                                                type="checkbox"
                                                name="family_ids[]"
                                                class="form-check-input family-checkbox"
                                                value="{{ $family->id }}"
                                                data-review="{{ $item['needs_review'] ? '1' : '0' }}"
                                                {{ $isChecked ? 'checked' : '' }}
                                                {{ !$canEdit ? 'disabled' : '' }}>

                                        </td>

                                        <td class="fw-bold">
                                            {{ $family->family_number }}
                                        </td>

                                        <td>
                                            {{ $family->head_of_family }}
                                        </td>

                                        <td>
                                            {{ $item['children_count'] }}
                                        </td>

                                        <td>
                                            {{ $item['elderly_count'] }}
                                        </td>

                                        <td>
                                            {{ $item['adults_count'] }}
                                        </td>

                                        <td class="fw-bold">
                                            {{ $item['total_members_count'] }}
                                        </td>

                                        <td>

                                            @if($item['needs_review'])

                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    تحتاج مراجعة
                                                </span>

                                                <div class="small text-muted mt-1">
                                                    تواريخ ميلاد ناقصة:
                                                    {{ $item['missing_birth_dates'] }}
                                                </div>

                                            @else

                                                <span class="badge bg-success">
                                                    مكتملة
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

                <div class="alert alert-info mt-3 mb-3">

                    <i class="fas fa-info-circle me-1"></i>

                    الاختيارات تحفظ كمسودة للمراجعة فقط.
                    لن يتم إنشاء عمليات توزيع أو خصم أي مخزون عند الحفظ.

                </div>

                @if($selection && $selection->status !== 'draft')

                    <div class="alert alert-warning">
                        هذه القائمة ليست مسودة، ولا يمكن تعديل اختياراتها حاليًا.
                    </div>

                @endif

                <!-- Save and Review Buttons -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">
                        {{ $canEdit ? 'يمكنك تعديل الاختيارات قبل الحفظ.' : 'القائمة للعرض فقط.' }}
                    </small>

                    <div class="d-flex flex-wrap gap-2">

                        @if($selection && $selection->items->isNotEmpty())

                            <a href="{{ route('distribution-cycles.beneficiaries.review', $distributionCycle->id) }}"
                               class="btn btn-success">

                                <i class="fas fa-clipboard-check me-1"></i>
                                الانتقال إلى مراجعة المستفيدين

                            </a>

                        @endif

                        @if($canEdit)

                            <button
                                type="submit"
                                class="btn btn-primary"
                                id="saveSelectionButton">

                                <i class="fas fa-save me-1"></i>
                                حفظ الاختيارات كمسودة

                            </button>

                        @endif

                    </div>

                </div>

            </div>
        </div>

    </form>

</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = Array.from(
        document.querySelectorAll('.family-checkbox')
    );

    const selectedCountElement = document.getElementById('selectedCount');
    const percentageElement = document.getElementById('selectionPercentage');
    const progressElement = document.getElementById('selectionProgress');

    const headerSelectedCount = document.getElementById('headerSelectedCount');
    const remainingPackagesElement = document.getElementById('remainingPackages');

    const saveButton = document.getElementById('saveSelectionButton');

    const autoSelectBtn = document.getElementById('autoSelectBtn');
    const clearSelectionBtn = document.getElementById('clearSelectionBtn');

    const searchInput = document.getElementById('familySearch');
    const reviewFilter = document.getElementById('reviewFilter');

    const maxSelection = {{ $maxSelection }};
    const canEdit = @json($canEdit);

    // حساب عدد العائلات المختارة
    function getSelectedCount() {

        return checkboxes.filter(function (checkbox) {
            return checkbox.checked;
        }).length;

    }

    // تحديث العداد وشريط التقدم
    function updateSelection() {

        const selected = getSelectedCount();

        const percentage = maxSelection > 0
            ? Math.min((selected / maxSelection) * 100, 100)
            : 0;

        selectedCountElement.textContent = selected;

        percentageElement.textContent =
            Math.round(percentage) + '%';

        progressElement.style.width =
            percentage + '%';

        headerSelectedCount.textContent = selected;

        remainingPackagesElement.textContent =
            Math.max(0, maxSelection - selected);

        // التحكم في الاختيارات حسب العدد المسموح
        if (canEdit) {

            checkboxes.forEach(function (checkbox) {

                if (!checkbox.checked && selected >= maxSelection) {
                    checkbox.disabled = true;
                } else {
                    checkbox.disabled = false;
                }

            });

        }

        if (saveButton) {
            saveButton.disabled = selected > maxSelection;
        }

    }

    // اختيار عدد محدد حسب ترتيب الأولوية
    function selectTopFamilies(limit) {

        if (!canEdit) {
            return;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        const numberToSelect = Math.min(
            limit,
            maxSelection,
            checkboxes.length
        );

        checkboxes.slice(0, numberToSelect).forEach(function (checkbox) {
            checkbox.checked = true;
        });

        updateSelection();

    }

    // الاختيار التلقائي
    if (autoSelectBtn) {

        autoSelectBtn.addEventListener('click', function () {

            selectTopFamilies(maxSelection);

        });

    }

    // الاختيار الجماعي 50 / 100 / 500
    document.querySelectorAll('.bulk-select').forEach(function (button) {

        button.addEventListener('click', function () {

            const limit = parseInt(button.dataset.limit, 10);

            selectTopFamilies(limit);

        });

    });

    // إلغاء جميع الاختيارات
    if (clearSelectionBtn) {

        clearSelectionBtn.addEventListener('click', function () {

            if (!canEdit) {
                return;
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = false;
            });

            updateSelection();

        });

    }

    // الاختيار اليدوي
    checkboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const selected = getSelectedCount();

            if (selected > maxSelection) {

                checkbox.checked = false;

                alert(
                    'لا يمكن اختيار عدد عائلات أكبر من عدد الطرود المتاحة.'
                );

            }

            updateSelection();

        });

    });

    // البحث والتصفية
    function filterFamilies() {

        const searchText = searchInput.value
            .trim()
            .toLowerCase();

        const filterValue = reviewFilter.value;

        document.querySelectorAll('.family-row').forEach(function (row) {

            const familyName = row.dataset.familyName.toLowerCase();

            const familyNumber = row.dataset.familyNumber.toLowerCase();

            const needsReview = row.dataset.review === '1';

            const matchesSearch =
                familyName.includes(searchText) ||
                familyNumber.includes(searchText);

            const matchesReview =
                filterValue === 'all' ||
                (filterValue === 'review' && needsReview) ||
                (filterValue === 'complete' && !needsReview);

            row.style.display =
                matchesSearch && matchesReview ? '' : 'none';

        });

    }

    if (searchInput) {

        searchInput.addEventListener('input', filterFamilies);

    }

    if (reviewFilter) {

        reviewFilter.addEventListener('change', filterFamilies);

    }

    // منع إرسال القائمة إذا تجاوزت الحد المسموح
    const beneficiaryForm = document.getElementById('beneficiaryForm');

    if (beneficiaryForm) {

        beneficiaryForm.addEventListener('submit', function (event) {

            if (getSelectedCount() > maxSelection) {

                event.preventDefault();

                alert(
                    'عدد العائلات المختارة أكبر من عدد الطرود المتاحة.'
                );

            }

        });

    }

    // تحديث البيانات عند فتح الصفحة
    updateSelection();

});
</script>

@endpush
