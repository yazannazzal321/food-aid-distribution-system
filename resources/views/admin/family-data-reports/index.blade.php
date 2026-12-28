@extends('layouts.app')

@section('content')

<div class="container-fluid py-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#173b35;">
                إدارة بلاغات أخطاء البيانات
            </h3>
            <p class="text-muted mb-0">
                مراجعة البلاغات المقدمة من المواطنين ومتابعة معالجتها.
            </p>
        </div>
    </div>

    {{-- الإحصائيات --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">إجمالي البلاغات</div>
                    <h3 class="fw-bold mt-2">{{ $statistics['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">بلاغات جديدة</div>
                    <h3 class="fw-bold text-secondary mt-2">{{ $statistics['pending'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">قيد المراجعة</div>
                    <h3 class="fw-bold text-primary mt-2">{{ $statistics['in_review'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">مكتملة</div>
                    <h3 class="fw-bold text-success mt-2">{{ $statistics['completed'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- رسائل النظام --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- البحث والتصفية --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.family-data-reports.index') }}">

                <div class="row g-3">

                    <div class="col-md-7">
                        <label class="form-label">بحث</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="رقم البلاغ أو اسم المواطن أو رقم العائلة">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">حالة البلاغ</label>

                        <select name="status" class="form-select">
                            <option value="">جميع الحالات</option>
                            <option value="pending" @selected(request('status') === 'pending')>جديد</option>
                            <option value="in_review" @selected(request('status') === 'in_review')>قيد المراجعة</option>
                            <option value="needs_info" @selected(request('status') === 'needs_info')>يحتاج معلومات</option>
                            <option value="approved" @selected(request('status') === 'approved')>مقبول</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>مرفوض</option>
                            <option value="completed" @selected(request('status') === 'completed')>مكتمل</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn w-100 text-white"
                                style="background:#173b35;">
                            بحث
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- جدول البلاغات --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold" style="color:#173b35;">
                قائمة البلاغات
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>رقم البلاغ</th>
                            <th>المواطن</th>
                            <th>رقم العائلة</th>
                            <th>الفرد</th>
                            <th>نوع الخطأ</th>
                            <th>تاريخ التقديم</th>
                            <th>الحالة</th>
                            <th>التفاصيل</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($reports as $report)

                            <tr>
                                <td>#{{ $report->id }}</td>

                                <td>
                                    {{ $report->user?->full_name ?? 'غير معروف' }}
                                </td>

                                <td>
                                    {{ $report->family?->family_number ?? 'غير معروف' }}
                                </td>

                                <td>
                                    {{ $report->member?->full_name ?? 'بيانات العائلة' }}
                                </td>

                                <td>
                                    @switch($report->field_name)
                                        @case('national_id') رقم الهوية @break
                                        @case('full_name') الاسم @break
                                        @case('birth_date') تاريخ الميلاد @break
                                        @case('relationship') صلة القرابة @break
                                        @case('address') العنوان @break
                                        @case('members_count') عدد أفراد الأسرة @break
                                        @default خطأ آخر
                                    @endswitch
                                </td>

                                <td>
                                    {{ $report->created_at?->format('Y-m-d') }}
                                </td>

                                <td>
                                    @switch($report->status)
                                        @case('pending')
                                            <span class="badge bg-secondary">جديد</span>
                                            @break

                                        @case('in_review')
                                            <span class="badge bg-primary">قيد المراجعة</span>
                                            @break

                                        @case('needs_info')
                                            <span class="badge bg-warning text-dark">يحتاج معلومات</span>
                                            @break

                                        @case('approved')
                                            <span class="badge bg-info text-dark">مقبول</span>
                                            @break

                                        @case('rejected')
                                            <span class="badge bg-danger">مرفوض</span>
                                            @break

                                        @case('completed')
                                            <span class="badge bg-success">مكتمل</span>
                                            @break
                                    @endswitch
                                </td>

                                <td>
                                    <a href="{{ route('admin.family-data-reports.show', $report) }}"
                                       class="btn btn-sm btn-outline-success">
                                        عرض التفاصيل
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="py-4 text-muted">
                                    لا توجد بلاغات مطابقة للبحث.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $reports->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
