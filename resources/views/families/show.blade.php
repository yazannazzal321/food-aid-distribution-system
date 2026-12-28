@extends('layouts.app')

@section('title', 'تفاصيل العائلة - Food Aid System')

@section('content')

<div class="container-fluid">

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">تفاصيل العائلة</h2>
            <p class="text-muted mb-0">
                عرض المعلومات الكاملة للعائلة
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('families.edit', $family->id) }}"
                class="btn btn-outline-success">
                تعديل بيانات العائلة
            </a>

            <a href="{{ url('/families') }}"
                class="btn btn-outline-secondary">
                العودة إلى العائلات
            </a>
        </div>
    </div>

    <!-- Family Information -->
    <div class="card stat-card mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-4">المعلومات الأساسية</h5>

            <div class="row g-4">

                <div class="col-md-4">
                    <span class="text-muted">رقم العائلة</span>
                    <h5 class="fw-bold">{{ $family->family_number }}</h5>
                </div>

                <div class="col-md-4">
                    <span class="text-muted">رب الأسرة</span>
                    <h5 class="fw-bold">{{ $family->head_of_family }}</h5>
                </div>

                <div class="col-md-4">
                    <span class="text-muted">العنوان</span>
                    <h5 class="fw-bold">{{ $family->address ?? 'غير محدد' }}</h5>
                </div>

                <div class="col-md-4">
                    <span class="text-muted">عدد أفراد الأسرة</span>
                    <h5 class="fw-bold">{{ $family->members_count }}</h5>
                </div>

                <div class="col-md-4">
                    <span class="text-muted">حالة العائلة</span>
                    <div>
                        @if($family->status === 'active')
                        <span class="badge bg-success">نشطة</span>
                        @else
                        <span class="badge bg-secondary">غير نشطة</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <span class="text-muted">تاريخ التسجيل</span>
                    <h5 class="fw-bold">
                        {{ $family->created_at ? $family->created_at->format('Y-m-d') : 'غير محدد' }}
                    </h5>
                </div>

            </div>
        </div>
    </div>

    <!-- Family Members -->
    <div class="card stat-card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">أفراد العائلة</h5>

                <div class="d-flex align-items-center gap-2">

                    <span class="badge bg-primary">
                        {{ $family->members->count() }} أفراد مسجلون
                    </span>

                    <a href="{{ route('family-members.create', ['family_id' => $family->id]) }}"
                        class="btn btn-success">
                        + إضافة فرد
                    </a>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الاسم الكامل</th>
                            <th>رقم الهوية</th>
                            <th>صلة القرابة</th>
                            <th>تاريخ الميلاد</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($family->members as $member)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $member->full_name }}</td>

                            <td>{{ $member->national_id ?? 'غير محدد' }}</td>

                            <td>{{ $member->relationship ?? 'غير محدد' }}</td>

                            <td>
                                {{ $member->birth_date ? $member->birth_date->format('Y-m-d') : 'غير محدد' }}
                            </td>

                            <td>
                                @if($member->relationship !== 'رب الأسرة')

                                <div class="d-flex gap-2 flex-wrap">

                                    <!-- Edit Button -->
                                    <a href="{{ route('family-members.edit', $member->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        تعديل
                                    </a>

                                    <!-- Delete Button -->
                                    <form
                                        action="{{ route('family-members.destroy', $member->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا الفرد؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                            حذف
                                        </button>

                                    </form>

                                </div>

                                @else

                                <span class="badge bg-secondary">
                                    رب الأسرة
                                </span>

                                @endif
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                لا يوجد أفراد مسجلون لهذه العائلة حاليًا
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <!-- Distributions -->
    <div class="card stat-card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">سجل المساعدات والتوزيعات</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>تاريخ التوزيع</th>
                            <th>حالة التوزيع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($family->distributions as $distribution)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $distribution->distribution_date->format('Y-m-d') }}</td>

                            <td>
                                @if($distribution->status === 'received')
                                <span class="badge bg-success">تم الاستلام</span>
                                @elseif($distribution->status === 'pending')
                                <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                @else
                                <span class="badge bg-secondary">ملغى</span>
                                @endif
                            </td>

                            <td>{{ $distribution->notes ?? 'لا توجد ملاحظات' }}</td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                لا توجد عمليات توزيع مسجلة لهذه العائلة
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection