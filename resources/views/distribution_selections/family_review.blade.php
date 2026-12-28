@extends('layouts.app')

@section('title', 'تدقيق بيانات العائلة')

@section('content')
<div class="container-fluid">

    {{-- رسائل النظام --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">تدقيق بيانات العائلة</h3>
            <p class="text-muted mb-0">
                مراجعة بيانات أفراد العائلة وتسجيل نتيجة التدقيق.
            </p>
        </div>

        <a href="{{ route('distribution-cycles.beneficiaries.review', $distributionCycle->id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i>
            العودة لقائمة المستفيدين
        </a>
    </div>

    {{-- معلومات الدورة --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">دورة التوزيع</small>
                    <div class="fw-bold">
                        {{ $distributionCycle->cycle_name }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">ترتيب العائلة في الأولوية</small>
                    <div class="fw-bold">
                        #{{ $item->priority_rank }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $family = $item->family;
        $members = $family?->members ?? collect();
        $missingBirthDates = $members->whereNull('birth_date')->count();
    @endphp

    @if(!$family)
        <div class="alert alert-danger">
            بيانات العائلة المرتبطة بهذا الاختيار غير موجودة.
        </div>
    @else

        {{-- معلومات العائلة --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white">
                <h5 class="mb-0">معلومات العائلة</h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-3">
                        <small class="text-muted">رقم العائلة</small>
                        <div class="fw-bold">
                            {{ $family->family_number }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">رب الأسرة</small>
                        <div class="fw-bold">
                            {{ $family->head_of_family }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">رقم الهوية</small>
                        <div class="fw-bold">
                            {{ $family->head_national_id ?? 'غير مسجل' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">العنوان</small>
                        <div class="fw-bold">
                            {{ $family->address }}
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- إحصائيات العائلة --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">إجمالي الأفراد</small>
                        <h3 class="mt-2 mb-0">
                            {{ $members->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">الأطفال</small>
                        <h3 class="mt-2 mb-0">
                            {{ $item->children_count }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">كبار السن</small>
                        <h3 class="mt-2 mb-0">
                            {{ $item->elderly_count }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">تواريخ الميلاد الناقصة</small>
                        <h3 class="mt-2 mb-0 {{ $missingBirthDates > 0 ? 'text-warning' : 'text-success' }}">
                            {{ $missingBirthDates }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- تنبيه --}}
        @if($missingBirthDates > 0)
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                يوجد {{ $missingBirthDates }} فرد دون تاريخ ميلاد.
                يجب التحقق من البيانات قبل اعتبار مراجعة العائلة مكتملة.
            </div>
        @endif

        {{-- أفراد العائلة --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white">
                <h5 class="mb-0">أفراد العائلة</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>الاسم الكامل</th>
                                <th>رقم الهوية</th>
                                <th>صلة القرابة</th>
                                <th>تاريخ الميلاد</th>
                                <th>العمر</th>
                                <th>التصنيف العمري</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($members as $index => $member)

                                @php
                                    $birthDate = $member->birth_date;
                                    $age = $birthDate ? $birthDate->age : null;

                                    $ageCategory = 'غير محدد';

                                    if ($birthDate && !$birthDate->isFuture()) {
                                        if ($age < 18) {
                                            $ageCategory = 'طفل';
                                        } elseif ($age >= 60) {
                                            $ageCategory = 'كبير سن';
                                        } else {
                                            $ageCategory = 'بالغ';
                                        }
                                    }
                                @endphp

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-bold">
                                        {{ $member->full_name }}
                                    </td>

                                    <td>
                                        {{ $member->national_id ?? 'غير مسجل' }}
                                    </td>

                                    <td>
                                        {{ $member->relationship ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        @if($birthDate)
                                            {{ $birthDate->format('Y-m-d') }}
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                غير مسجل
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($birthDate && !$birthDate->isFuture())
                                            {{ $age }} سنة
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        @if($ageCategory === 'طفل')
                                            <span class="badge bg-info text-dark">
                                                طفل
                                            </span>
                                        @elseif($ageCategory === 'كبير سن')
                                            <span class="badge bg-primary">
                                                كبير سن
                                            </span>
                                        @elseif($ageCategory === 'بالغ')
                                            <span class="badge bg-secondary">
                                                بالغ
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                غير محدد
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        لا يوجد أفراد مسجلون لهذه العائلة.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

        {{-- نتيجة المراجعة السابقة --}}
        @if($item->reviewed_at)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <h5 class="mb-0">نتيجة المراجعة السابقة</h5>
                </div>

                <div class="card-body">

                    <p>
                        <strong>الحالة:</strong>

                        @if($item->review_status === 'reviewed')
                            <span class="badge bg-success">تمت المراجعة</span>
                        @elseif($item->review_status === 'requires_update')
                            <span class="badge bg-warning text-dark">تحتاج تحديثًا</span>
                        @else
                            <span class="badge bg-secondary">قيد الانتظار</span>
                        @endif
                    </p>

                    <p>
                        <strong>المراجع:</strong>
                        {{ $item->reviewedBy?->name ?? 'غير محدد' }}
                    </p>

                    <p>
                        <strong>تاريخ المراجعة:</strong>
                        {{ $item->reviewed_at->format('Y-m-d H:i') }}
                    </p>

                    @if($item->review_notes)
                        <p class="mb-0">
                            <strong>ملاحظات المراجع:</strong>
                            {{ $item->review_notes }}
                        </p>
                    @endif

                </div>

            </div>

        @endif

        {{-- نموذج المراجعة --}}
        @if($item->selection?->status === 'draft')

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <h5 class="mb-0">تسجيل نتيجة التدقيق</h5>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ route('distribution-cycles.beneficiaries.family-review.store', [$distributionCycle->id, $item->id]) }}">

                        @csrf

                        <div class="mb-3">

                            <label for="review_status" class="form-label">
                                نتيجة المراجعة
                            </label>

                            <select name="review_status"
                                    id="review_status"
                                    class="form-select"
                                    required>

                                <option value="">
                                    اختر نتيجة المراجعة
                                </option>

                                <option value="reviewed"
                                    {{ old('review_status', $item->review_status) === 'reviewed' ? 'selected' : '' }}>
                                    تمت مراجعة البيانات
                                </option>

                                <option value="requires_update"
                                    {{ old('review_status', $item->review_status) === 'requires_update' ? 'selected' : '' }}>
                                    البيانات تحتاج إلى تحديث
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label for="review_notes" class="form-label">
                                ملاحظات المراجع
                            </label>

                            <textarea
                                name="review_notes"
                                id="review_notes"
                                class="form-control"
                                rows="4"
                                maxlength="2000"
                                placeholder="اكتب نتيجة التدقيق أو البيانات التي تحتاج إلى تحديث..."
                            >{{ old('review_notes', $item->review_notes) }}</textarea>

                        </div>

                        <div class="alert alert-info">
                            حفظ نتيجة المراجعة لن يغيّر بيانات العائلة الأصلية.
                            أي تصحيح للبيانات سيتم التعامل معه بشكل منفصل.
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i>
                            حفظ نتيجة المراجعة
                        </button>

                    </form>

                </div>

            </div>

        @else

            <div class="alert alert-secondary">
                لا يمكن تعديل نتيجة التدقيق لأن قائمة المستفيدين ليست في حالة المسودة.
            </div>

        @endif

    @endif

</div>
@endsection
