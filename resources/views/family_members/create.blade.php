
@extends('layouts.app')

@section('title', 'إضافة أفراد العائلة - Food Aid System')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">إضافة أفراد العائلة</h2>
        <p class="text-muted">يمكنك إضافة أكثر من فرد للعائلة وحفظهم جميعاً مرة واحدة.</p>
    </div>

    <div class="card stat-card">
        <div class="card-body">

            <form action="{{ route('family-members.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold">العائلة</label>

                    <select name="family_id" class="form-select" required>
                        <option value="">-- اختر العائلة --</option>

                        @foreach($families as $family)
                            <option value="{{ $family->id }}"
                                {{ old('family_id', request('family_id')) == $family->id ? 'selected' : '' }}>
                                رقم العائلة: {{ $family->family_number }}
                                - رب الأسرة: {{ $family->head_of_family }}
                            </option>
                        @endforeach
                    </select>

                    @error('family_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">بيانات أفراد العائلة</h5>

                    <button type="button" class="btn btn-outline-success" id="addMember">
                        + إضافة فرد آخر
                    </button>
                </div>

                <div id="membersContainer">

                    @php
                        $oldMembers = old('members', [
                            [
                                'full_name' => '',
                                'national_id' => '',
                                'relationship' => '',
                                'birth_date' => '',
                            ]
                        ]);
                    @endphp

                    @foreach($oldMembers as $index => $member)
                        <div class="member-row border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 member-title">
                                    الفرد {{ $index + 1 }}
                                </h6>

                                <button type="button" class="btn btn-sm btn-outline-danger remove-member">
                                    حذف الفرد
                                </button>
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الاسم الكامل</label>
                                    <input type="text"
                                           name="members[{{ $index }}][full_name]"
                                           class="form-control"
                                           value="{{ $member['full_name'] ?? '' }}"
                                           maxlength="150"
                                           required>

                                    @error("members.$index.full_name")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">رقم الهوية</label>
                                    <input type="text"
                                           name="members[{{ $index }}][national_id]"
                                           class="form-control"
                                           value="{{ $member['national_id'] ?? '' }}"
                                           maxlength="20">

                                    @error("members.$index.national_id")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">صلة القرابة</label>

                                    <select name="members[{{ $index }}][relationship]"
                                            class="form-select" required>
                                        <option value="">-- اختر صلة القرابة --</option>

                                        @foreach(['رب الأسرة', 'زوجة', 'ابن', 'ابنة', 'أب', 'أم', 'أخ', 'أخت', 'أخرى'] as $relationship)
                                            <option value="{{ $relationship }}"
                                                {{ ($member['relationship'] ?? '') == $relationship ? 'selected' : '' }}>
                                                {{ $relationship }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error("members.$index.relationship")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">تاريخ الميلاد</label>
                                    <input type="date"
                                           name="members[{{ $index }}][birth_date]"
                                           class="form-control"
                                           value="{{ $member['birth_date'] ?? '' }}">

                                    @error("members.$index.birth_date")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

                <div class="alert alert-info">
                    يمكنك إضافة جميع أفراد الأسرة من هنا، وسيتم تحديث عدد أفراد العائلة تلقائياً بعد الحفظ.
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ request('family_id') ? route('families.show', request('family_id')) : route('families.index') }}"
                       class="btn btn-secondary">
                        إلغاء
                    </a>

                    <button type="submit" class="btn btn-success">
                        حفظ جميع الأفراد
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<template id="memberTemplate">
    <div class="member-row border rounded p-3 mb-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0 member-title">فرد جديد</h6>

            <button type="button" class="btn btn-sm btn-outline-danger remove-member">
                حذف الفرد
            </button>
        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" class="form-control"
                       data-field="full_name" maxlength="150" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">رقم الهوية</label>
                <input type="text" class="form-control"
                       data-field="national_id" maxlength="20">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">صلة القرابة</label>

                <select class="form-select" data-field="relationship" required>
                    <option value="">-- اختر صلة القرابة --</option>
                    <option value="رب الأسرة">رب الأسرة</option>
                    <option value="زوجة">زوجة</option>
                    <option value="ابن">ابن</option>
                    <option value="ابنة">ابنة</option>
                    <option value="أب">أب</option>
                    <option value="أم">أم</option>
                    <option value="أخ">أخ</option>
                    <option value="أخت">أخت</option>
                    <option value="أخرى">أخرى</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ الميلاد</label>
                <input type="date" class="form-control"
                       data-field="birth_date">
            </div>

        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('membersContainer');
    const template = document.getElementById('memberTemplate');
    const addButton = document.getElementById('addMember');

    function updateMemberTitles() {
        const rows = container.querySelectorAll('.member-row');

        rows.forEach((row, index) => {
            row.querySelector('.member-title').textContent =
                'الفرد ' + (index + 1);

            row.querySelector('.remove-member').disabled =
                rows.length === 1;
        });
    }

    function addMember() {
        const fragment = template.content.cloneNode(true);
        const row = fragment.querySelector('.member-row');

        container.appendChild(fragment);

        const rows = container.querySelectorAll('.member-row');
        const index = rows.length - 1;

        row.querySelectorAll('[data-field]').forEach(input => {
            const field = input.dataset.field;
            input.name = `members[${index}][${field}]`;
        });

        updateMemberTitles();
    }

    addButton.addEventListener('click', addMember);

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-member')) {
            const rows = container.querySelectorAll('.member-row');

            if (rows.length > 1) {
                event.target.closest('.member-row').remove();
                updateMemberTitles();
            }
        }
    });

    updateMemberTitles();
});
</script>
@endsection
