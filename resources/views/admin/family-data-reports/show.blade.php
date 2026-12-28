@extends('layouts.app')

@section('content')

<div class="container py-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1" style="color:#173b35;">
                تفاصيل البلاغ #{{ $report->id }}
            </h3>

            <p class="text-muted mb-0">
                مراجعة بلاغ المواطن واتخاذ الإجراء المناسب.
            </p>
        </div>

        <a href="{{ route('admin.family-data-reports.index') }}"
           class="btn btn-outline-secondary">
            العودة للبلاغات
        </a>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- معلومات البلاغ --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#173b35;">
                معلومات البلاغ
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="text-muted small">رقم البلاغ</div>
                    <div class="fw-bold">#{{ $report->id }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">اسم المواطن</div>
                    <div class="fw-bold">
                        {{ $report->user?->full_name ?? 'غير معروف' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">رقم هوية مقدم البلاغ</div>
                    <div class="fw-bold">
                        {{ $report->user?->national_id ?? 'غير معروف' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">رقم العائلة</div>
                    <div class="fw-bold">
                        {{ $report->family?->family_number ?? 'غير معروف' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">رب الأسرة</div>
                    <div class="fw-bold">
                        {{ $report->family?->head_of_family ?? 'غير معروف' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">الفرد المعني</div>
                    <div class="fw-bold">
                        {{ $report->member?->full_name ?? 'بيانات العائلة' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">نوع الخطأ</div>
                    <div class="fw-bold">
                        @switch($report->field_name)
                            @case('national_id') رقم الهوية @break
                            @case('full_name') الاسم @break
                            @case('birth_date') تاريخ الميلاد @break
                            @case('relationship') صلة القرابة @break
                            @case('address') العنوان @break
                            @case('members_count') عدد أفراد الأسرة @break
                            @default خطأ آخر
                        @endswitch
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">تاريخ التقديم</div>
                    <div class="fw-bold">
                        {{ $report->created_at?->format('Y-m-d H:i') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">حالة البلاغ الحالية</div>
                    <div class="fw-bold">
                        @switch($report->status)
                            @case('pending') جديد @break
                            @case('in_review') قيد المراجعة @break
                            @case('needs_info') يحتاج معلومات @break
                            @case('approved') مقبول @break
                            @case('rejected') مرفوض @break
                            @case('completed') مكتمل @break
                        @endswitch
                    </div>
                </div>

            </div>

            <hr>

            <h6 class="fw-bold mb-2">شرح المشكلة</h6>

            <div class="alert alert-light border">
                {{ $report->description }}
            </div>

            <h6 class="fw-bold mb-2">القيمة الصحيحة المقترحة</h6>

            <div class="alert alert-light border mb-0">
                {{ $report->suggested_value ?: 'لم يتم تقديم قيمة مقترحة.' }}
            </div>

        </div>
    </div>

    {{-- تنفيذ التصحيح --}}
    @php

        $correctableFields = [
            'national_id',
            'full_name',
            'birth_date',
            'relationship',
            'address'
        ];

        $hasCorrection = $report->logs
            ->contains('action_type', 'correction');

        $canApplyCorrection =
            $report->status === 'approved' &&
            $report->suggested_value !== null &&
            trim($report->suggested_value) !== '' &&
            in_array($report->field_name, $correctableFields) &&
            !$hasCorrection;

        if ($report->field_name === 'address') {

            $currentValue = $report->family?->address;

        } elseif ($report->member) {

            $currentValue = $report->member->{$report->field_name};

            if ($report->field_name === 'birth_date' && $currentValue) {
                $currentValue = $currentValue->format('Y-m-d');
            }

        } else {

            $currentValue = null;

        }

        $relationships = [
            'زوجة', 'ابن', 'ابنة', 'أب',
            'أم', 'أخ', 'أخت', 'أخرى'
        ];

    @endphp

    @if ($canApplyCorrection)

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color:#173b35;">
                    تنفيذ التصحيح على بيانات العائلة
                </h5>
            </div>

            <div class="card-body">

                <div class="alert alert-warning">
                    <strong>تنبيه مهم:</strong>

                    أدخل أو اختر القيمة النهائية التي اعتمدتها الإدارة.
                    لن يتم اعتماد اقتراح المواطن تلقائياً.
                    سيتم تسجيل القيمة القديمة والجديدة واسم منفذ التصحيح.
                </div>

                <div class="row g-3 mb-4">

                    {{-- القيمة الحالية --}}
                    <div class="col-md-4">

                        <label class="form-label fw-bold">
                            القيمة الحالية
                        </label>

                        <div class="form-control bg-light">
                            {{ $currentValue ?? 'غير متوفرة' }}
                        </div>

                    </div>

                    {{-- اقتراح المواطن --}}
                    <div class="col-md-4">

                        <label class="form-label fw-bold">
                            اقتراح المواطن
                        </label>

                        <div class="form-control bg-light">
                            {{ $report->suggested_value }}
                        </div>

                    </div>

                    {{-- القيمة النهائية المعتمدة --}}
                    @if ($report->field_name === 'relationship')

                        <div class="col-md-4">

                            <label for="final_value" class="form-label fw-bold">
                                القيمة النهائية المعتمدة
                            </label>

                            <select id="final_value"
                                    form="applyCorrectionForm"
                                    name="final_value"
                                    class="form-select"
                                    required>

                                @foreach ($relationships as $relationship)

                                    <option value="{{ $relationship }}"
                                        @selected(old('final_value', in_array($report->suggested_value, $relationships, true) ? $report->suggested_value : $currentValue) === $relationship)>

                                        {{ $relationship }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    @else

                        <div class="col-md-4">

                            <label for="final_value" class="form-label fw-bold">
                                القيمة النهائية المعتمدة
                            </label>

                            <input type="text"
                                   id="final_value"
                                   form="applyCorrectionForm"
                                   name="final_value"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old('final_value', $report->suggested_value) }}"
                                   required>

                        </div>

                    @endif

                </div>

                <form id="applyCorrectionForm"
                      method="POST"
                      action="{{ route('admin.family-data-reports.apply-correction', $report) }}"
                      onsubmit="return confirm('هل تأكدت من صحة القيمة النهائية؟ سيتم تعديل بيانات العائلة فعلياً.');">

                    @csrf

                    <button type="submit"
                            class="btn text-white px-4"
                            style="background:#173b35;">

                        تنفيذ التصحيح واعتماد البيانات

                    </button>

                </form>

            </div>
        </div>

    @elseif ($report->status === 'approved' && in_array($report->field_name, ['members_count', 'other']))

        <div class="alert alert-info">
            هذا النوع من البلاغات يحتاج معالجة يدوية،
            ولا يمكن تنفيذ تصحيحه تلقائياً.
        </div>

    @elseif ($hasCorrection)

        <div class="alert alert-success">
            تم تنفيذ التصحيح لهذا البلاغ مسبقاً،
            ولا يمكن تنفيذه مرة أخرى.
        </div>

    @endif

    {{-- سجل التعديلات --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#173b35;">
                سجل التعديلات على بيانات العائلة
            </h5>
        </div>

        <div class="card-body">

            @if ($report->logs->isEmpty())

                <div class="text-muted text-center py-3">
                    لا توجد تعديلات مسجلة لهذا البلاغ حتى الآن.
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th>الحقل</th>
                                <th>القيمة القديمة</th>
                                <th>القيمة الجديدة</th>
                                <th>منفذ التعديل</th>
                                <th>تاريخ التعديل</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($report->logs as $log)

                                <tr>

                                    <td>
                                        @switch($log->field_name)
                                            @case('national_id') رقم الهوية @break
                                            @case('full_name') الاسم @break
                                            @case('birth_date') تاريخ الميلاد @break
                                            @case('relationship') صلة القرابة @break
                                            @case('address') العنوان @break
                                            @default {{ $log->field_name }}
                                        @endswitch
                                    </td>

                                    <td>
                                        {{ $log->old_value ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $log->new_value ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $log->actionUser?->full_name ?? 'غير معروف' }}
                                    </td>

                                    <td>
                                        {{ $log->created_at?->format('Y-m-d H:i') ?? '—' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>
    </div>

    {{-- مراجعة البلاغ والرد على المواطن --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#173b35;">
                مراجعة البلاغ والرد على المواطن
            </h5>
        </div>

        <div class="card-body">

            @if ($report->reviewer)

                <div class="alert alert-light border mb-4">

                    <strong>آخر مراجعة بواسطة:</strong>
                    {{ $report->reviewer->full_name }}

                    @if ($report->reviewed_at)

                        <br>

                        <strong>تاريخ المراجعة:</strong>
                        {{ $report->reviewed_at->format('Y-m-d H:i') }}

                    @endif

                </div>

            @endif

            <form method="POST"
                  action="{{ route('admin.family-data-reports.update', $report) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        حالة البلاغ
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="in_review"
                            @selected(old('status', $report->status) === 'in_review')>
                            قيد المراجعة
                        </option>

                        <option value="needs_info"
                            @selected(old('status', $report->status) === 'needs_info')>
                            يحتاج معلومات إضافية
                        </option>

                        <option value="approved"
                            @selected(old('status', $report->status) === 'approved')>
                            مقبول
                        </option>

                        <option value="rejected"
                            @selected(old('status', $report->status) === 'rejected')>
                            مرفوض
                        </option>

                        <option value="completed"
                            @selected(old('status', $report->status) === 'completed')>
                            مكتمل
                        </option>

                    </select>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-bold">
                        رد الإدارة على المواطن
                    </label>

                    <textarea name="admin_response"
                              class="form-control"
                              rows="4"
                              maxlength="2000"
                              placeholder="اكتب توضيحاً للمواطن حول نتيجة مراجعة البلاغ...">{{ old('admin_response', $report->admin_response) }}</textarea>

                </div>

                <div class="alert alert-warning">

                    <strong>تنبيه:</strong>

                    تغيير حالة البلاغ لا يعدّل بيانات العائلة تلقائياً.
                    يجب تنفيذ التصحيح من القسم المخصص أعلاه بعد مراجعة القيم.

                </div>

                <button type="submit"
                        class="btn text-white px-4"
                        style="background:#173b35;">

                    حفظ المراجعة

                </button>

            </form>

        </div>
    </div>

</div>

@endsection