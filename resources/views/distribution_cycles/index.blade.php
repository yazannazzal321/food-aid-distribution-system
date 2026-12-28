@extends('layouts.app')

@section('title', 'دورات التوزيع')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">دورات التوزيع</h2>
            <p class="text-muted mb-0">
                إدارة دورات توزيع المساعدات الغذائية ومتابعة حالتها.
            </p>
        </div>

        <a href="{{ route('distribution-cycles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            إنشاء دورة جديدة
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">جميع دورات التوزيع</h5>
        </div>

        <div class="card-body">

            @if($cycles->isEmpty())

                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h5>لا توجد دورات توزيع حتى الآن</h5>
                    <p class="text-muted">
                        ابدأ بإنشاء دورة توزيع جديدة لتنظيم عمليات توزيع المساعدات.
                    </p>
                    <a href="{{ route('distribution-cycles.create') }}"
                       class="btn btn-primary">
                        إنشاء أول دورة
                    </a>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th>رقم الدورة</th>
                                <th>اسم الدورة</th>
                                <th>تاريخ البداية</th>
                                <th>تاريخ النهاية</th>
                                <th>الطرود المخصصة</th>
                                <th>عمليات التوزيع</th>
                                <th>حالة الدورة</th>
                                <th>حالة قائمة المستفيدين</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cycles as $cycle)

                                @php
                                    $selection = $cycle->selection;
                                @endphp

                                <tr>
                                    <td class="fw-bold">#{{ $cycle->id }}</td>

                                    <td>{{ $cycle->cycle_name }}</td>

                                    <td>
                                        {{ $cycle->start_date
                                            ? $cycle->start_date->format('Y-m-d')
                                            : '—' }}
                                    </td>

                                    <td>
                                        {{ $cycle->end_date
                                            ? $cycle->end_date->format('Y-m-d')
                                            : 'غير محدد' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            {{ number_format($cycle->allocated_packages) }}
                                        </span>
                                    </td>

                                    <td>{{ $cycle->distributions_count }}</td>

                                    {{-- حالة دورة التوزيع --}}
                                    <td>
                                        @switch($cycle->status)

                                            @case('draft')
                                                <span class="badge bg-secondary">
                                                    مسودة
                                                </span>
                                                @break

                                            @case('active')
                                                <span class="badge bg-success">
                                                    نشطة
                                                </span>
                                                @break

                                            @case('completed')
                                                <span class="badge bg-primary">
                                                    مكتملة
                                                </span>
                                                @break

                                            @case('cancelled')
                                                <span class="badge bg-danger">
                                                    ملغاة
                                                </span>
                                                @break

                                            @default
                                                <span class="badge bg-secondary">
                                                    غير معروفة
                                                </span>

                                        @endswitch
                                    </td>

                                    {{-- حالة قائمة المستفيدين --}}
                                    <td>
                                        @if(!$selection)

                                            <span class="badge bg-secondary">
                                                لم يتم الاختيار
                                            </span>

                                        @else

                                            @switch($selection->status)

                                                @case('draft')
                                                    <span class="badge bg-secondary">
                                                        مسودة
                                                    </span>
                                                    @break

                                                @case('pending_review')
                                                    <span class="badge bg-warning text-dark">
                                                        قيد المراجعة
                                                    </span>
                                                    @break

                                                @case('approved')
                                                    <span class="badge bg-success">
                                                        معتمدة
                                                    </span>
                                                    @break

                                                @default
                                                    <span class="badge bg-secondary">
                                                        {{ $selection->status }}
                                                    </span>

                                            @endswitch

                                        @endif
                                    </td>

                                    {{-- الإجراءات --}}
                                    <td>
                                        <div class="d-flex justify-content-center gap-1 flex-wrap">

                                            <a href="{{ route('distribution-cycles.show', $cycle->id) }}"
                                               class="btn btn-sm btn-info text-white">
                                                التفاصيل
                                            </a>

                                            @if($selection)
                                                <a href="{{ route('distribution-cycles.beneficiaries.review', $cycle->id) }}"
                                                   class="btn btn-sm btn-success">
                                                    مراجعة القائمة
                                                </a>
                                            @endif

                                            @if($cycle->status === 'draft')
                                                <a href="{{ route('distribution-cycles.edit', $cycle->id) }}"
                                                   class="btn btn-sm btn-warning">
                                                    تعديل
                                                </a>
                                            @endif

                                            @if($cycle->distributions_count == 0)
                                                <form action="{{ route('distribution-cycles.destroy', $cycle->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('هل أنت متأكد من حذف هذه الدورة؟');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        حذف
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="text-muted mt-3">
                    إجمالي دورات التوزيع: {{ $cycles->count() }}
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
