@extends('layouts.app')

@section('content')

    <div class="container-fluid" dir="rtl">

        <div class="mb-4">

            <a href="{{ route('users.index') }}" class="text-decoration-none text-muted">
                ← العودة إلى المستخدمين
            </a>

            <h2 class="fw-bold mt-3 mb-1">تعديل بيانات المستخدم</h2>

            <p class="text-muted">
                تعديل بيانات الحساب: {{ $user->full_name }}
            </p>

        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>يرجى مراجعة الأخطاء التالية:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">بيانات الحساب</h5>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('users.update', $user->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                رقم الهوية *
                            </label>

                            <input type="text" name="national_id" class="form-control"
                                value="{{ old('national_id', $user->national_id) }}" maxlength="20" required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                الاسم الكامل *
                            </label>

                            <input type="text" name="full_name" class="form-control"
                                value="{{ old('full_name', $user->full_name) }}" maxlength="150" required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                رقم الهاتف
                            </label>

                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"
                                maxlength="20">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                نوع الحساب *
                            </label>

                            <select name="role" class="form-select" required>

                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    مسؤول
                                </option>

                                <option value="employee" {{ old('role', $user->role) === 'employee' ? 'selected' : '' }}>
                                    موظف
                                </option>

                                <option value="citizen" {{ old('role', $user->role) === 'citizen' ? 'selected' : '' }}>
                                    مواطن
                                </option>

                            </select>

                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-success px-4">
                            حفظ التعديلات
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">
                            إلغاء
                        </a>

                    </div>

                </form>

            </div>

        </div>


        {{-- تغيير كلمة المرور --}}

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">تغيير كلمة المرور</h5>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('users.update-password', $user->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                كلمة المرور الجديدة *
                            </label>

                            <input type="password" name="password" class="form-control" minlength="8" required
                                autocomplete="new-password">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                تأكيد كلمة المرور *
                            </label>

                            <input type="password" name="password_confirmation" class="form-control" minlength="8" required
                                autocomplete="new-password">

                        </div>

                    </div>

                    <div class="mt-3">

                        <button type="submit" class="btn btn-warning px-4">
                            تغيير كلمة المرور
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection