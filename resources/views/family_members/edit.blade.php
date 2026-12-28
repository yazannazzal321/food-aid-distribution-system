@extends('layouts.app')

@section('title', 'تعديل بيانات فرد - Food Aid System')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">تعديل بيانات فرد</h2>
            <p class="text-muted mb-0">
                تعديل بيانات {{ $member->full_name }}
            </p>
        </div>

        <a href="{{ route('families.show', $member->family_id) }}"
            class="btn btn-secondary">
            العودة إلى تفاصيل العائلة
        </a>
    </div>

    <div class="card stat-card">
        <div class="card-body">

            <form action="{{ route('family-members.update', $member->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">العائلة</label>

                    <input type="text"
                        class="form-control"
                        value="عائلة رقم {{ $member->family->family_number }}"
                        disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">الاسم الكامل</label>

                    <input type="text"
                        name="full_name"
                        class="form-control"
                        value="{{ old('full_name', $member->full_name) }}"
                        required>

                    @error('full_name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم الهوية</label>

                    <input type="text"
                        name="national_id"
                        class="form-control"
                        value="{{ old('national_id', $member->national_id) }}">

                    @error('national_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">صلة القرابة</label>

                    <select name="relationship" class="form-select" required>
                        @php
                        $relationships = [
                        'زوجة', 'ابن', 'ابنة', 'أب',
                        'أم', 'أخ', 'أخت', 'أخرى'
                        ];
                        @endphp

                        @foreach($relationships as $relationship)
                        <option value="{{ $relationship }}"
                            {{ old('relationship', $member->relationship) === $relationship ? 'selected' : '' }}>
                            {{ $relationship }}
                        </option>
                        @endforeach
                    </select>

                    @error('relationship')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">تاريخ الميلاد</label>

                    <input type="date"
                        name="birth_date"
                        class="form-control"
                        value="{{ old('birth_date', $member->birth_date ? $member->birth_date->format('Y-m-d') : '') }}">

                    @error('birth_date')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2 justify-content-end">

                    <a href="{{ route('families.show', $member->family_id) }}"
                        class="btn btn-secondary">
                        إلغاء
                    </a>

                    <button type="submit" class="btn btn-success">
                        حفظ التعديلات
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection