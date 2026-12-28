@extends('layouts.app')

@section('title', 'أفراد العائلات - Food Aid System')

@section('content')

<div class="container-fluid">

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">أفراد العائلات</h2>
            <p class="text-muted mb-0">
                عرض وإدارة جميع أفراد العائلات المسجلة
            </p>
        </div>

        <a href="{{ route('family-members.create') }}"
            class="btn btn-success">
            + إضافة فرد
        </a>
    </div>

    <!-- Members Count -->
    <div class="card stat-card mb-4">
        <div class="card-body">
            <h6 class="text-muted">إجمالي أفراد العائلات</h6>
            <h3 class="fw-bold text-success">
                {{ $members->count() }}
            </h3>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card stat-card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">قائمة أفراد العائلات</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الاسم الكامل</th>
                            <th>رقم الهوية</th>
                            <th>العائلة</th>
                            <th>صلة القرابة</th>
                            <th>تاريخ الميلاد</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($members as $member)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $member->full_name }}</td>

                            <td>
                                {{ $member->national_id ?? 'غير محدد' }}
                            </td>

                            <td>
                                @if($member->family)
                                {{ $member->family->head_of_family }}
                                ({{ $member->family->family_number }})
                                @else
                                غير محدد
                                @endif
                            </td>

                            <td>
                                {{ $member->relationship ?? 'غير محدد' }}
                            </td>

                            <td>
                                {{ $member->birth_date
                                        ? $member->birth_date->format('Y-m-d')
                                        : 'غير محدد' }}
                            </td>

                            <td>
                                <form
                                    action="{{ route('family-members.destroy', $member->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الفرد؟ سيتم تحديث عدد أفراد العائلة تلقائيًا.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                لا يوجد أفراد مسجلون حاليًا.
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