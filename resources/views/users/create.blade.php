@extends('layouts.app')

@section('content')

    <div class="container-fluid" dir="rtl">

        <div class="mb-4">
            <a href="{{ route('users.index') }}" class="text-decoration-none text-muted">
                ← العودة إلى المستخدمين
            </a>

            <h2 class="fw-bold mt-3 mb-1">إضافة مستخدم جديد</h2>
            <p class="text-muted">إنشاء حساب مسؤول أو موظف أو مواطن جديد في النظام.</p>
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

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">بيانات الحساب</h5>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('users.store') }}" method="POST">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">رقم الهوية *</label>
                            <input type="text" name="national_id" class="form-control" value="{{ old('national_id') }}"
                                maxlength="20" required placeholder="أدخل رقم الهوية">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">الاسم الكامل *</label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}"
                                maxlength="150" required placeholder="أدخل الاسم الكامل">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="20"
                                placeholder="أدخل رقم الهاتف">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">نوع الحساب *</label>

                            <select name="role" class="form-select" required>

                                <option value="">اختر نوع الحساب</option>

                                <option value="admin" @selected(old('role') === 'admin')>
                                    مسؤول
                                </option>

                                <option value="employee" @selected(old('role') === 'employee')>
                                    موظف
                                </option>

                                <option value="citizen" @selected(old('role') === 'citizen')>
                                    مواطن
                                </option>

                            </select>

                            <small class="text-muted">
                                حساب المسؤول يمتلك صلاحيات إدارية كاملة.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">كلمة المرور *</label>
                            <input type="password" name="password" class="form-control" minlength="8" required
                                autocomplete="new-password" placeholder="أدخل كلمة المرور">
                            <small class="text-muted">يجب ألا تقل عن 8 أحرف.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">تأكيد كلمة المرور *</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" required
                                autocomplete="new-password" placeholder="أعد إدخال كلمة المرور">
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-success px-4">
                            إنشاء الحساب
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">
                            إلغاء
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection