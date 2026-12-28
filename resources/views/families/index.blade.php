@extends('layouts.app')

@section('title', 'إدارة العائلات - Food Aid System')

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
            <h2 class="fw-bold">إدارة العائلات</h2>
            <p class="text-muted mb-0">
                عرض وإدارة العائلات المسجلة في النظام
            </p>
        </div>

        <a href="{{ route('families.create') }}" class="btn btn-success">
            + إضافة عائلة
        </a>
    </div>

    <!-- Total Families -->
    <div class="card stat-card mb-4">
        <div class="card-body">
            <h6 class="text-muted">إجمالي العائلات</h6>
            <h3 class="fw-bold text-success">
                {{ \App\Models\Family::count() }}
            </h3>
        </div>
    </div>

    <!-- Search -->
    <div class="card stat-card mb-4">
        <div class="card-body">

            <form action="{{ route('families.index') }}" method="GET">
                <div class="row align-items-end">

                    <div class="col-md-10 mb-2">
                        <label class="form-label">البحث عن عائلة</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="ابحث برقم العائلة أو رقم الهوية أو اسم رب الأسرة...">
                    </div>

                    <div class="col-md-2 mb-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            بحث
                        </button>

                        <a href="{{ route('families.index') }}"
                            class="btn btn-secondary">
                            مسح
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Families Table -->
    <div class="card stat-card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">قائمة العائلات</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>رقم العائلة</th>
                            <th>رب الأسرة</th>
                            <th>رقم الهوية</th>
                            <th>العنوان</th>
                            <th>عدد الأفراد</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($families as $family)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $family->family_number }}</td>

                            <td>{{ $family->head_of_family }}</td>

                            <td>
                                {{ $family->head_national_id ?? 'غير محدد' }}
                            </td>

                            <td>{{ $family->address ?? 'غير محدد' }}</td>

                            <td>{{ $family->members_count }}</td>

                            <td>
                                @if($family->status === 'active')
                                <span class="badge bg-success">نشطة</span>
                                @else
                                <span class="badge bg-secondary">غير نشطة</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">

                                    <!-- Details Button -->
                                    <a
                                        href="{{ route('families.show', $family->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        التفاصيل
                                    </a>

                                    <!-- Edit Button -->
                                    <a
                                        href="{{ route('families.edit', $family->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                        تعديل
                                    </a>

                                    <!-- Delete Button -->
                                    <form
                                        action="{{ route('families.destroy', $family->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذه العائلة وجميع أفرادها؟ لا يمكن التراجع عن هذا الإجراء.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                            حذف
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">

                                @if($search !== '')
                                لا توجد نتائج مطابقة لبحثك.
                                @else
                                لا توجد عائلات مسجلة حاليًا.
                                @endif

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="text-muted mt-2">
                عدد النتائج: {{ $families->count() }}
            </div>

        </div>
    </div>

</div>

@endsection