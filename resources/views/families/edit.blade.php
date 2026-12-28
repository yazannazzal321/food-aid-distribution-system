@extends('layouts.app')

@section('title', 'تعديل بيانات العائلة - Food Aid System')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">تعديل بيانات العائلة</h2>
                <p class="text-muted mb-0">
                    تعديل معلومات العائلة رقم {{ $family->family_number }}
                </p>
            </div>

            <a href="{{ route('families.show', $family->id) }}" class="btn btn-secondary">
                العودة إلى التفاصيل
            </a>
        </div>

        <div class="card stat-card">
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('families.update', $family->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">رقم العائلة</label>
                        <input type="text" class="form-control" value="{{ $family->family_number }}" disabled>
                        <small class="text-muted">لا يمكن تغيير رقم العائلة.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">اسم رب الأسرة</label>
                        <input type="text" name="head_of_family" class="form-control"
                            value="{{ old('head_of_family', $family->head_of_family) }}" required maxlength="150">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">رقم هوية رب الأسرة</label>
                        <input type="text" id="head_national_id" name="head_national_id" class="form-control"
                            value="{{ old('head_national_id', $family->head_national_id) }}" required maxlength="20">
                    </div>

                    <div class="mb-3 {{ old('head_change_type') ? '' : 'd-none' }}" id="head-change-type-container">
                        <label class="form-label">سبب تغيير رقم الهوية</label>

                        <select name="head_change_type" id="head_change_type" class="form-select">
                            <option value="">اختر سبب التغيير</option>

                            <option value="correction" {{ old('head_change_type') === 'correction' ? 'selected' : '' }}>
                                تصحيح رقم الهوية للشخص نفسه
                            </option>

                            <option value="replacement" {{ old('head_change_type') === 'replacement' ? 'selected' : '' }}>
                                تغيير رب الأسرة إلى شخص آخر
                            </option>
                        </select>

                        <div class="alert alert-warning mt-2 mb-0">
                            <strong>تنبيه:</strong>
                            تصحيح الهوية يحتفظ بحساب الشخص وكلمة مروره.
                            أما تغيير رب الأسرة فيعطّل الحساب السابق وينشئ حساباً جديداً.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ ميلاد رب الأسرة</label>

                        <input type="date" name="head_birth_date" class="form-control"
                            value="{{ old('head_birth_date', optional($family->members->firstWhere('relationship', 'رب الأسرة')?->birth_date)->format('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" class="form-control"
                            value="{{ old('address', $family->address) }}" maxlength="255">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">حالة العائلة</label>

                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $family->status) === 'active' ? 'selected' : '' }}>
                                نشطة
                            </option>

                            <option value="inactive" {{ old('status', $family->status) === 'inactive' ? 'selected' : '' }}>
                                غير نشطة
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            حفظ التعديلات
                        </button>

                        <a href="{{ route('families.show', $family->id) }}" class="btn btn-secondary">
                            إلغاء
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nationalIdInput = document.getElementById('head_national_id');
            const changeTypeContainer = document.getElementById('head-change-type-container');
            const changeTypeSelect = document.getElementById('head_change_type');

            const originalNationalId = @json($family->head_national_id);

            function updateChangeTypeVisibility() {
                const identityChanged =
                    nationalIdInput.value.trim() !== String(originalNationalId);

                changeTypeContainer.classList.toggle('d-none', !identityChanged);

                changeTypeSelect.required = identityChanged;

                if (!identityChanged) {
                    changeTypeSelect.value = '';
                }
            }

            nationalIdInput.addEventListener('input', updateChangeTypeVisibility);

            updateChangeTypeVisibility();
        });
    </script>

@endsection