@extends('layouts.app')

@section('title', 'مراجعة المستفيدين')

@section('content')
<div class="container-fluid">

    {{-- رسائل النظام --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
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

    @php
        $unreviewedCount = $selection->items
            ->filter(fn($item) => $item->needs_review && $item->review_status !== 'reviewed')
            ->count();

        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    {{-- عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">مراجعة المستفيدين</h3>
            <p class="text-muted mb-0">
                مراجعة قائمة العائلات المختارة قبل اعتمادها للدورة.
            </p>
        </div>

        <a href="{{ route('distribution-cycles.show', $distributionCycle->id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i>
            العودة للدورة
        </a>
    </div>

    {{-- معلومات الدورة --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">معلومات دورة التوزيع</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted">اسم الدورة</small>
                    <div class="fw-bold">
                        {{ $distributionCycle->cycle_name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">عدد الطرود المخصصة</small>
                    <div class="fw-bold">
                        {{ $distributionCycle->allocated_packages }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">تاريخ البداية</small>
                    <div class="fw-bold">
                        {{ $distributionCycle->start_date?->format('Y-m-d') ?? '—' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- حالة القائمة والإحصائيات --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">حالة القائمة</small>

                    <div class="mt-2">
                        @switch($selection->status)

                            @case('draft')
                                <span class="badge bg-secondary fs-6">مسودة</span>
                                @break

                            @case('pending_review')
                                <span class="badge bg-warning text-dark fs-6">قيد المراجعة</span>
                                @break

                            @case('approved')
                                <span class="badge bg-success fs-6">معتمدة</span>
                                @break

                            @case('cancelled')
                                <span class="badge bg-danger fs-6">ملغاة</span>
                                @break

                        @endswitch
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">العائلات المختارة</small>
                    <h3 class="mb-0 mt-2">
                        {{ $selection->items->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">مشاكل تحتاج إلى مراجعة</small>
                    <h3 class="mb-0 mt-2 {{ $unreviewedCount > 0 ? 'text-warning' : 'text-success' }}">
                        {{ $unreviewedCount }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">الطرود المتبقية من المخصص</small>
                    <h3 class="mb-0 mt-2">
                        {{ max(0, $distributionCycle->allocated_packages - $selection->items->count()) }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- تنبيه البيانات الناقصة --}}
    @if($unreviewedCount > 0)

        <div class="alert alert-warning">
            <h6 class="alert-heading">
                <i class="bi bi-exclamation-triangle"></i>
                توجد عائلات تحتاج إلى مراجعة
            </h6>

            هناك {{ $unreviewedCount }} عائلة لديها مشاكل في البيانات
            لم يتم الانتهاء من مراجعتها.

            يجب معالجة هذه الحالات قبل إرسال القائمة أو اعتمادها.
        </div>

    @else

        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            اجتازت جميع العائلات المختارة التدقيق المطلوب.
            لا توجد عائلات تحتاج إلى مراجعة يدوية.
        </div>

    @endif

    {{-- جدول المستفيدين --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">قائمة العائلات المختارة</h5>

            <span class="text-muted">
                {{ $selection->items->count() }} عائلة
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>الترتيب</th>
                            <th>رقم العائلة</th>
                            <th>رب الأسرة</th>
                            <th>الأطفال</th>
                            <th>كبار السن</th>
                            <th>البالغون</th>
                            <th>إجمالي الأفراد</th>
                            <th>تواريخ ميلاد ناقصة</th>
                            <th>حالة البيانات</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($selection->items->sortBy('priority_rank') as $item)

                            <tr>

                                <td>
                                    <span class="badge bg-primary">
                                        #{{ $item->priority_rank }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->family?->family_number ?? '—' }}
                                </td>

                                <td>
                                    {{ $item->family?->head_of_family ?? '—' }}
                                </td>

                                <td>{{ $item->children_count }}</td>

                                <td>{{ $item->elderly_count }}</td>

                                <td>{{ $item->adults_count }}</td>

                                <td>{{ $item->total_members_count }}</td>

                                <td>{{ $item->missing_birth_dates }}</td>

                                {{-- حالة التدقيق --}}
                                <td>

                                    @if(!$item->needs_review)

                                        <span class="badge bg-success">
                                            اجتازت التدقيق الآلي
                                        </span>

                                    @elseif($item->review_status === 'reviewed')

                                        <span class="badge bg-success">
                                            تم التدقيق
                                        </span>

                                    @elseif($item->review_status === 'requires_update')

                                        <span class="badge bg-danger">
                                            تحتاج تحديثًا
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            تحتاج تدقيق
                                        </span>

                                    @endif

                                </td>

                                {{-- إجراء التدقيق --}}
                                <td>

                                    @if($item->needs_review && $item->review_status !== 'reviewed')

                                        <a href="{{ route(
                                            'distribution-cycles.beneficiaries.family-review.show',
                                            [$distributionCycle->id, $item->id]
                                        ) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="bi bi-search"></i>
                                            تدقيق البيانات

                                        </a>

                                    @else

                                        <span class="text-muted small">لا يوجد إجراء مطلوب</span>

                                    @endif

                                </td>

                            </tr>

                            @if($item->needs_review && $item->review_status !== 'reviewed')

                                <tr class="table-warning">
                                    <td colspan="10">
                                        <small>
                                            <strong>تنبيه:</strong>
                                            يرجى مراجعة بيانات أفراد العائلة
                                            {{ $item->family?->family_number ?? '' }}.

                                            عدد تواريخ الميلاد الناقصة:
                                            {{ $item->missing_birth_dates }}.
                                        </small>
                                    </td>
                                </tr>

                            @endif

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    لا توجد عائلات في قائمة المستفيدين.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- سجل المراجعة --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">سجل إجراءات المراجعة</h5>
        </div>

        <div class="card-body">

            @forelse($selection->history->sortByDesc('action_date') as $history)

                <div class="border-bottom pb-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap">

                        <strong>

                            @switch($history->action)

                                @case('submitted_for_review')
                                    تم إرسال القائمة للمراجعة
                                    @break

                                @case('approved')
                                    تم اعتماد القائمة
                                    @break

                                @case('approval_revoked')
                                    تم إلغاء الاعتماد
                                    @break

                                @default
                                    {{ $history->action }}

                            @endswitch

                        </strong>

                        <small class="text-muted">
                            {{ $history->action_date?->format('Y-m-d H:i') ?? '—' }}
                        </small>

                    </div>

                    <small class="text-muted">
                        بواسطة:
                        {{ $history->actionBy?->full_name ?? 'غير محدد' }}
                    </small>

                    @if($history->reason)
                        <div class="mt-2">
                            <strong>السبب:</strong>
                            {{ $history->reason }}
                        </div>
                    @endif

                    @if($history->notes)
                        <div class="mt-1">
                            {{ $history->notes }}
                        </div>
                    @endif

                </div>

            @empty

                <p class="text-muted mb-0">
                    لا توجد إجراءات مسجلة حتى الآن.
                </p>

            @endforelse

        </div>

    </div>

    {{-- معلومات الاعتماد --}}
    @if($selection->status === 'approved')

        <div class="alert alert-success">

            <strong>تم اعتماد القائمة.</strong>

            <div class="mt-2">
                المعتمد:
                {{ $selection->approvedBy?->full_name ?? 'غير محدد' }}
            </div>

            <div>
                تاريخ الاعتماد:
                {{ $selection->approved_at?->format('Y-m-d H:i') ?? '—' }}
            </div>

            <p class="mb-0 mt-2">
                اعتماد القائمة لا يعني تنفيذ التوزيع أو خصم الطرود من المخزون.
            </p>

        </div>

    @endif

    {{-- إجراءات القائمة --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h5 class="mb-3">إجراءات القائمة</h5>

            @if($selection->status === 'draft')

                @if($selection->items->count() > 0 && $unreviewedCount === 0)

                    <div class="alert alert-success">
                        القائمة جاهزة للإرسال للمراجعة.
                        جميع العائلات اجتازت التدقيق المطلوب.
                    </div>

                    <form method="POST"
                          action="{{ route('distribution-cycles.beneficiaries.submit', $distributionCycle->id) }}"
                          onsubmit="return confirm('هل تريد إرسال القائمة للمراجعة؟');">

                        @csrf

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i>
                            إرسال القائمة للمراجعة
                        </button>

                    </form>

                @else

                    <div class="alert alert-warning mb-0">
                        لا يمكن إرسال القائمة حاليًا.
                        يجب إضافة عائلات للقائمة ومراجعة جميع الحالات التي لديها مشاكل فعلية.
                    </div>

                @endif

            @elseif($selection->status === 'pending_review')

                @if($isAdmin)

                    @if($unreviewedCount === 0)

                        <div class="alert alert-info">
                            القائمة جاهزة للاعتماد.
                            لا توجد حالات تدقيق معلقة.
                        </div>

                        <form method="POST"
                              action="{{ route('distribution-cycles.beneficiaries.approve', $distributionCycle->id) }}"
                              onsubmit="return confirm('هل أنت متأكد من اعتماد قائمة المستفيدين؟');">

                            @csrf

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                اعتماد القائمة
                            </button>

                        </form>

                    @else

                        <div class="alert alert-warning mb-0">
                            لا يمكن اعتماد القائمة قبل مراجعة جميع العائلات التي لديها مشاكل فعلية.
                        </div>

                    @endif

                @else

                    <div class="alert alert-warning mb-0">
                        القائمة قيد المراجعة، وبانتظار اعتماد المدير.
                    </div>

                @endif

            @elseif($selection->status === 'approved')

                @if($isAdmin)

                    <div class="alert alert-success">
                        القائمة معتمدة، ولم يتم تنفيذ التوزيع أو خصم المخزون.
                    </div>

                    <form method="POST"
                          action="{{ route('distribution-cycles.beneficiaries.revoke', $distributionCycle->id) }}"
                          onsubmit="return confirm('هل تريد إلغاء اعتماد القائمة وإعادتها إلى المسودة؟');">

                        @csrf

                        <div class="mb-3">
                            <label for="reason" class="form-label">
                                سبب إلغاء الاعتماد
                            </label>

                            <textarea name="reason"
                                      id="reason"
                                      class="form-control"
                                      rows="3"
                                      required
                                      minlength="3"
                                      placeholder="اكتب سبب إلغاء الاعتماد..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            إلغاء الاعتماد وإعادة القائمة للمسودة
                        </button>

                    </form>

                @else

                    <div class="alert alert-success mb-0">
                        القائمة معتمدة.
                    </div>

                @endif

            @else

                <p class="text-muted mb-0">
                    لا توجد إجراءات متاحة لهذه القائمة حاليًا.
                </p>

            @endif

        </div>

    </div>

</div>
@endsection
