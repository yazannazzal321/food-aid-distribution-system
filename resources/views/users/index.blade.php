@extends('layouts.app')

@section('content')

    <div class="container-fluid" dir="rtl">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">إدارة المستخدمين</h2>
                <p class="text-muted mb-0">
                    إدارة حسابات المسؤولين والموظفين والمواطنين
                </p>
            </div>

            <a href="{{ route('users.create') }}" class="btn btn-success">
                + إضافة مستخدم جديد
            </a>

        </div>

        {{-- Messages --}}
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

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted">إجمالي المستخدمين</div>
                    <h3 class="fw-bold mb-0">
                        {{ $statistics['total'] }}
                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted">المستخدمون النشطون</div>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $statistics['active'] }}
                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted">المستخدمون المعطّلون</div>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $statistics['inactive'] }}
                    </h3>
                </div>
            </div>

        </div>


        {{-- Search and Filters --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">البحث والتصفية</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('users.index') }}" method="GET">

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">

                            <label class="form-label fw-semibold">
                                البحث عن مستخدم
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="رقم الهوية أو الاسم أو الهاتف...">

                        </div>


                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                نوع الحساب
                            </label>

                            <select name="role" class="form-select">

                                <option value="">جميع الأدوار</option>

                                <option value="admin" @selected(request('role') === 'admin')>
                                    مسؤول
                                </option>

                                <option value="employee" @selected(request('role') === 'employee')>
                                    موظف
                                </option>

                                <option value="citizen" @selected(request('role') === 'citizen')>
                                    مواطن
                                </option>

                            </select>

                        </div>


                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                حالة الحساب
                            </label>

                            <select name="status" class="form-select">

                                <option value="">جميع الحالات</option>

                                <option value="active" @selected(request('status') === 'active')>
                                    نشط
                                </option>

                                <option value="inactive" @selected(request('status') === 'inactive')>
                                    معطّل
                                </option>

                            </select>

                        </div>


                        <div class="col-md-2 d-flex gap-2">

                            <button type="submit" class="btn btn-success flex-fill">
                                بحث
                            </button>

                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                مسح
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Users Table --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="mb-0 fw-bold">قائمة المستخدمين</h5>

                    <span class="text-muted small">
                        عدد النتائج: {{ $users->total() }}
                    </span>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>رقم</th>
                            <th>رقم الهوية</th>
                            <th>الاسم الكامل</th>
                            <th>رقم الهاتف</th>
                            <th>الدور</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td>{{ $user->id }}</td>

                                <td>{{ $user->national_id }}</td>

                                <td class="fw-semibold">
                                    {{ $user->full_name }}
                                </td>

                                <td>
                                    {{ $user->phone ?? '—' }}
                                </td>


                                {{-- Role --}}
                                <td>

                                    @if($user->role === 'admin')

                                        <span class="badge bg-danger">
                                            مسؤول
                                        </span>

                                    @elseif($user->role === 'employee')

                                        <span class="badge bg-primary">
                                            موظف
                                        </span>

                                    @else

                                        <span class="badge bg-info text-dark">
                                            مواطن
                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($user->is_active)

                                        <span class="badge bg-success">
                                            نشط
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            معطّل
                                        </span>

                                    @endif

                                </td>


                                {{-- Created At --}}
                                <td>
                                    {{ $user->created_at?->format('Y-m-d') ?? '—' }}
                                </td>


                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary">
                                            تعديل
                                        </a>


                                        @if($user->id !== auth()->id())

                                            <form action="{{ route('users.toggle-status', $user->id) }}" method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من تغيير حالة هذا الحساب؟')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                                    {{ $user->is_active ? 'تعطيل' : 'تفعيل' }}

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center text-muted py-5">

                                    <div class="mb-2">
                                        لا توجد نتائج مطابقة للبحث.
                                    </div>

                                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-success">
                                        عرض جميع المستخدمين
                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="card-footer bg-white">

                {{ $users->links() }}

            </div>

        </div>

    </div>

@endsection