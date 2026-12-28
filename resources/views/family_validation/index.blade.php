@extends('layouts.app')

@section('title', 'التدقيق الذكي للعائلات')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-2">التدقيق الذكي للعائلات</h2>

                <p class="text-muted mb-0">
                    فحص بيانات العائلات واكتشاف الأخطاء والبيانات الناقصة.
                </p>
            </div>

            <form action="{{ route('family-validation.scan') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-success px-4 py-2">
                    <i class="bi bi-arrow-repeat"></i>
                    تشغيل الفحص الآن
                </button>
            </form>

        </div>


        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Error Messages --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">

                <strong>تعذر تنفيذ العملية:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Statistics Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            إجمالي العائلات المفحوصة
                        </div>

                        <h2 class="fw-bold text-primary">
                            {{ $statistics['total'] }}
                        </h2>

                        <small class="text-muted">
                            العائلات النشطة
                        </small>

                    </div>
                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            عائلات مكتملة
                        </div>

                        <h2 class="fw-bold text-success">
                            {{ $statistics['complete'] }}
                        </h2>

                        <small class="text-muted">
                            لا توجد مشكلات مكتشفة
                        </small>

                    </div>
                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            تحتاج استكمال البيانات
                        </div>

                        <h2 class="fw-bold text-warning">
                            {{ $statistics['needs_completion'] }}
                        </h2>

                        <small class="text-muted">
                            توجد تحذيرات
                        </small>

                    </div>
                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            تحتاج تدخل المسؤول
                        </div>

                        <h2 class="fw-bold text-danger">
                            {{ $statistics['requires_admin'] }}
                        </h2>

                        <small class="text-muted">
                            توجد أخطاء
                        </small>

                    </div>
                </div>
            </div>

        </div>


        {{-- Issue Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card stat-card h-100 border-start border-danger border-4">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            الأخطاء المفتوحة
                        </div>

                        <h3 class="fw-bold text-danger">
                            {{ $issueStatistics['errors'] }}
                        </h3>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card stat-card h-100 border-start border-warning border-4">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            التحذيرات المفتوحة
                        </div>

                        <h3 class="fw-bold text-warning">
                            {{ $issueStatistics['warnings'] }}
                        </h3>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card stat-card h-100 border-start border-success border-4">
                    <div class="card-body">

                        <div class="text-muted mb-2">
                            المشكلات المحلولة
                        </div>

                        <h3 class="fw-bold text-success">
                            {{ $issueStatistics['resolved'] }}
                        </h3>

                    </div>
                </div>
            </div>

        </div>


        {{-- Issues Table --}}
        <div class="card stat-card">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">
                    سجل مشكلات العائلات
                </h5>

            </div>


            <div class="card-body">

                {{-- Filters --}}
                <form method="GET" action="{{ route('family-validation.index') }}" class="row g-3 mb-4">

                    <div class="col-md-4">

                        <input type="text" name="search" class="form-control"
                            placeholder="ابحث برقم العائلة أو اسم رب الأسرة..." value="{{ request('search') }}">

                    </div>


                    <div class="col-md-3">

                        <select name="severity" class="form-select">

                            <option value="">
                                كل مستويات الخطورة
                            </option>

                            <option value="error" {{ request('severity') === 'error' ? 'selected' : '' }}>
                                أخطاء
                            </option>

                            <option value="warning" {{ request('severity') === 'warning' ? 'selected' : '' }}>
                                تحذيرات
                            </option>

                        </select>

                    </div>


                    <div class="col-md-3">

                        <select name="status" class="form-select">

                            <option value="">
                                كل الحالات
                            </option>

                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>
                                مفتوحة
                            </option>

                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>
                                محلولة
                            </option>

                            <option value="ignored" {{ request('status') === 'ignored' ? 'selected' : '' }}>
                                متجاهلة
                            </option>

                        </select>

                    </div>


                    <div class="col-md-2 d-flex gap-2">

                        <button type="submit" class="btn btn-primary w-100">
                            بحث
                        </button>

                        <a href="{{ route('family-validation.index') }}" class="btn btn-outline-secondary">
                            إعادة
                        </a>

                    </div>

                </form>


                {{-- Table --}}
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>رقم العائلة</th>
                                <th>رب الأسرة</th>
                                <th>الفرد المعني</th>
                                <th>المشكلة</th>
                                <th>الخطورة</th>
                                <th>الحالة</th>
                                <th>تاريخ الاكتشاف</th>
                                <th>الإجراء</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($issues as $issue)

                                <tr>

                                    {{-- ID --}}
                                    <td>
                                        {{ $issue->id }}
                                    </td>


                                    {{-- Family Number --}}
                                    <td>
                                        {{ $issue->family?->family_number ?? '-' }}
                                    </td>


                                    {{-- Family Head --}}
                                    <td>
                                        {{ $issue->family?->head_of_family ?? '-' }}
                                    </td>


                                    {{-- Family Member --}}
                                    <td>
                                        {{ $issue->familyMember?->full_name ?? '-' }}
                                    </td>


                                    {{-- Issue --}}
                                    <td>

                                        <strong>
                                            {{ $issue->title }}
                                        </strong>

                                        @if($issue->description)

                                            <div class="text-muted small mt-1">
                                                {{ $issue->description }}
                                            </div>

                                        @endif

                                        @if($issue->status === 'resolved' && $issue->resolution_notes)

                                            <div class="text-success small mt-2">
                                                سبب الحل:
                                                {{ $issue->resolution_notes }}
                                            </div>

                                        @endif

                                    </td>


                                    {{-- Severity --}}
                                    <td>

                                        @if($issue->severity === 'error')

                                            <span class="badge bg-danger">
                                                خطأ
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark">
                                                تحذير
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if($issue->status === 'open')

                                            <span class="badge bg-danger">
                                                مفتوحة
                                            </span>

                                        @elseif($issue->status === 'resolved')

                                            <span class="badge bg-success">
                                                محلولة
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                متجاهلة
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Detection Date --}}
                                    <td>
                                        {{ $issue->detected_at?->format('Y-m-d H:i') ?? '-' }}
                                    </td>


                                    {{-- Actions --}}
                                    <td>

                                        <div class="d-flex flex-column gap-2">

                                            {{-- Edit Family --}}
                                            @if($issue->family)

                                                <a href="{{ route('families.edit', $issue->family->id) }}"
                                                    class="btn btn-sm btn-outline-primary">

                                                    تعديل العائلة

                                                </a>

                                            @endif


                                            {{-- Edit Family Member --}}
                                            @if($issue->familyMember)

                                                <a href="{{ route('family-members.edit', $issue->familyMember->id) }}"
                                                    class="btn btn-sm btn-outline-success">

                                                    تعديل الفرد

                                                </a>

                                            @endif


                                            {{-- Resolve Issue --}}
                                            @if($issue->status === 'open')

                                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="collapse"
                                                    data-bs-target="#resolveIssue{{ $issue->id }}">

                                                    معالجة المشكلة

                                                </button>

                                            @endif

                                        </div>


                                        {{-- Resolution Form --}}
                                        @if($issue->status === 'open')

                                            <div class="collapse mt-2" id="resolveIssue{{ $issue->id }}">

                                                <div class="card card-body bg-light">

                                                    <form method="POST"
                                                        action="{{ route('family-validation.resolve', $issue->id) }}">

                                                        @csrf

                                                        <label class="form-label fw-bold">
                                                            سبب المعالجة
                                                        </label>

                                                        <textarea name="resolution_notes" class="form-control mb-2" rows="3"
                                                            minlength="5" maxlength="2000"
                                                            placeholder="اكتب كيف تم تصحيح المشكلة..." required></textarea>


                                                        <button type="submit" class="btn btn-success btn-sm w-100">

                                                            تأكيد المعالجة

                                                        </button>

                                                    </form>

                                                </div>

                                            </div>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center py-5">

                                        <div class="text-muted">

                                            <h5>
                                                لا توجد مشكلات مسجلة
                                            </h5>

                                            <p class="mb-0">
                                                يمكنك تشغيل الفحص لاكتشاف المشكلات.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="mt-3">

                    {{ $issues->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection