@extends('layouts.app')

@section('title', 'سجل تدقيق العائلات')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">سجل تدقيق العائلات</h3>
                <p class="text-muted mb-0">
                    متابعة جميع الأحداث والتغييرات المسجلة في نظام التحقق من بيانات العائلات.
                </p>
            </div>

            <a href="{{ route('family-validation.index') }}" class="btn btn-outline-secondary">
                العودة إلى لوحة التدقيق
            </a>
        </div>


        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">إجمالي الأحداث</div>
                        <h3 class="fw-bold mb-0">{{ $statistics['total'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">اكتشاف مشكلات</div>
                        <h3 class="fw-bold text-primary mb-0">
                            {{ $statistics['detected'] }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">تحديثات</div>
                        <h3 class="fw-bold text-info mb-0">
                            {{ $statistics['updated'] }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">حل تلقائي</div>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $statistics['auto_resolved'] }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-2">حل يدوي</div>
                        <h3 class="fw-bold text-secondary mb-0">
                            {{ $statistics['manually_resolved'] }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>


        {{-- Search and Filters --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('family-validation.audit-history') }}">

                    <div class="row g-3 align-items-end">

                        <div class="col-md-6">
                            <label class="form-label">البحث عن عائلة</label>

                            <input type="text" name="search" class="form-control" placeholder="رقم العائلة أو اسم رب الأسرة"
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">نوع الحدث</label>

                            <select name="action" class="form-select">
                                <option value="">جميع الأحداث</option>

                                <option value="detected" {{ request('action') === 'detected' ? 'selected' : '' }}>
                                    اكتشاف مشكلة
                                </option>

                                <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>
                                    تحديث مشكلة
                                </option>

                                <option value="auto_resolved" {{ request('action') === 'auto_resolved' ? 'selected' : '' }}>
                                    حل تلقائي
                                </option>

                                <option value="manually_resolved" {{ request('action') === 'manually_resolved' ? 'selected' : '' }}>
                                    حل يدوي
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">

                            <button type="submit" class="btn btn-primary flex-fill">
                                بحث
                            </button>

                            <a href="{{ route('family-validation.audit-history') }}" class="btn btn-outline-secondary">
                                إعادة
                            </a>

                        </div>

                    </div>

                </form>

            </div>
        </div>


        {{-- Audit History Table --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">الأحداث المسجلة</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>العائلة</th>
                                <th>الفرد</th>
                                <th>نوع الحدث</th>
                                <th>الحالة السابقة</th>
                                <th>الحالة الجديدة</th>
                                <th>بواسطة</th>
                                <th>التاريخ والوقت</th>
                                <th>التفاصيل</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($logs as $log)

                                <tr>

                                    <td>{{ $log->id }}</td>

                                    <td>
                                        @if($log->family)
                                            <div class="fw-semibold">
                                                {{ $log->family->family_number }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $log->family->head_of_family }}
                                            </small>
                                        @else
                                            <span class="text-muted">غير متاح</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $log->familyMember?->full_name ?? '—' }}
                                    </td>

                                    <td>
                                        @php
                                            $actionLabels = [
                                                'detected' => 'اكتشاف مشكلة',
                                                'updated' => 'تحديث مشكلة',
                                                'auto_resolved' => 'حل تلقائي',
                                                'manually_resolved' => 'حل يدوي',
                                            ];

                                            $actionColors = [
                                                'detected' => 'primary',
                                                'updated' => 'info',
                                                'auto_resolved' => 'success',
                                                'manually_resolved' => 'secondary',
                                            ];
                                        @endphp

                                        <span class="badge bg-{{ $actionColors[$log->action] ?? 'dark' }}">
                                            {{ $actionLabels[$log->action] ?? $log->action }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $log->old_status ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $log->new_status ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $log->actionBy?->name ?? 'النظام' }}
                                    </td>

                                    <td>
                                        @if($log->created_at)
                                            <div>
                                                {{ $log->created_at->format('Y-m-d') }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $log->created_at->format('h:i A') }}
                                            </small>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                                            data-bs-target="#log-details-{{ $log->id }}">
                                            التفاصيل
                                        </button>
                                    </td>

                                </tr>

                                <tr class="collapse" id="log-details-{{ $log->id }}">

                                    <td colspan="9" class="bg-light">

                                        <div class="p-3">

                                            <div class="mb-2">
                                                <strong>الملاحظة:</strong>

                                                <span>
                                                    {{ $log->notes ?? 'لا توجد ملاحظات.' }}
                                                </span>
                                            </div>

                                            @if($log->issue)

                                                <div class="mb-2">
                                                    <strong>المشكلة:</strong>

                                                    {{ $log->issue->title }}
                                                </div>

                                                <div>
                                                    <strong>وصف المشكلة:</strong>

                                                    {{ $log->issue->description ?? '—' }}
                                                </div>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-5">

                                        <div class="text-muted">
                                            لا توجد أحداث مسجلة حتى الآن.
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            @if($logs->hasPages())

                <div class="card-footer bg-white">
                    {{ $logs->links() }}
                </div>

            @endif

        </div>

    </div>

@endsection