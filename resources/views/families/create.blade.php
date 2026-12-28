@extends('layouts.app')

@section('title', 'إضافة عائلة جديدة - Food Aid System')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold">إضافة عائلة جديدة</h2>
            <p class="text-muted">أدخل بيانات رب الأسرة والعائلة</p>
        </div>

        <div class="card stat-card">
            <div class="card-body">

                <form action="{{ route('families.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- Family Head Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اسم رب الأسرة</label>
                            <input type="text" name="head_of_family" class="form-control"
                                value="{{ old('head_of_family') }}" required>

                            @error('head_of_family')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- National ID -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم هوية رب الأسرة</label>
                            <input type="text" name="head_national_id" class="form-control"
                                value="{{ old('head_national_id') }}" maxlength="20" required>

                            @error('head_national_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Birth Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ ميلاد رب الأسرة</label>
                            <input type="date" name="head_birth_date" class="form-control"
                                value="{{ old('head_birth_date') }}" max="{{ date('Y-m-d') }}" required>

                            @error('head_birth_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">العنوان</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">

                            @error('address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">حالة العائلة</label>

                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                    نشطة
                                </option>

                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                    غير نشطة
                                </option>
                            </select>

                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('families.index') }}" class="btn btn-secondary">
                            إلغاء
                        </a>

                        <button type="submit" class="btn btn-success">
                            حفظ العائلة
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection