@extends('layouts.app')

@section('title', 'تفاصيل دورة التوزيع')

@section('content')
    <div class="container-fluid">

        @php
            $statusLabels = [
                'draft' => 'مسودة',
                'active' => 'نشطة',
                'completed' => 'مكتملة',
                'cancelled' => 'ملغاة',
            ];

            $statusColors = [
                'draft' => 'secondary',
                'active' => 'success',
                'completed' => 'primary',
                'cancelled' => 'danger',
            ];

            $readyInventoryItem = $distributionCycle->package
                ?->inventoryItems
                    ?->firstWhere('item_type', 'ready_package');

            $distributions = $distributionCycle->distributions;

            $selection = $distributionCycle->selection;

            $totalDistributions = $distributions->count();

            $receivedDistributions = $distributions
                ->where('status', 'received')->count();

            $pendingDistributions = $distributions
                ->where('status', 'pending')->count();

            $cancelledDistributions = $distributions
                ->where('status', 'cancelled')->count();

            $canCreateDistributions =
                $selection &&
                $selection->status === 'approved' &&
                $distributions->isEmpty() &&
                in_array($distributionCycle->status, ['draft', 'active']);

            $isAdmin = auth()->check() && auth()->user()->role === 'admin';

            $canCompleteCycle =
                $isAdmin &&
                $distributionCycle->status === 'active' &&
                $pendingDistributions === 0;

            $canCancelCycle =
                $isAdmin &&
                in_array($distributionCycle->status, ['draft', 'active']);
        @endphp

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-1">تفاصيل دورة التوزيع</h2>
                <p class="text-muted mb-0">
                    متابعة معلومات دورة التوزيع وعملياتها.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                @if(in_array($distributionCycle->status, ['draft', 'active']))
                    <a href="{{ route('distribution-cycles.beneficiaries', $distributionCycle->id) }}" class="btn btn-primary">
                        <i class="fas fa-users me-1"></i>
                        اختيار المستفيدين
                    </a>
                @endif

                <a href="{{ route('distribution-cycles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right me-1"></i>
                    رجوع إلى الدورات
                </a>

            </div>
        </div>

        <!-- Cycle Information -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h5 class="fw-bold mb-0">
                        {{ $distributionCycle->cycle_name }}
                    </h5>

                    <span class="badge bg-{{ $statusColors[$distributionCycle->status] ?? 'secondary' }}">
                        {{ $statusLabels[$distributionCycle->status] ?? $distributionCycle->status }}
                    </span>

                </div>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="text-muted mb-1">رقم الدورة</div>
                        <h5>#{{ $distributionCycle->id }}</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">اسم الدورة</div>
                        <h5>{{ $distributionCycle->cycle_name }}</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">حالة الدورة</div>
                        <h5>
                            <span class="badge bg-{{ $statusColors[$distributionCycle->status] ?? 'secondary' }}">
                                {{ $statusLabels[$distributionCycle->status] ?? $distributionCycle->status }}
                            </span>
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">الطرد الغذائي المخصص</div>
                        <h5>
                            {{ $distributionCycle->package->package_name ?? 'غير محدد' }}
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">الكمية المتوفرة حاليًا</div>

                        <h5>
                            @if($readyInventoryItem)
                                {{ number_format($readyInventoryItem->quantity, 2) }}
                                {{ $readyInventoryItem->unit }}
                            @else
                                غير متوفر
                            @endif
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">الطرود المخصصة للدورة</div>
                        <h5>
                            {{ number_format($distributionCycle->allocated_packages) }}
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">تاريخ البداية</div>
                        <h6>
                            {{ $distributionCycle->start_date?->format('Y-m-d') ?? '—' }}
                        </h6>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">تاريخ النهاية</div>
                        <h6>
                            {{ $distributionCycle->end_date?->format('Y-m-d') ?? 'غير محدد' }}
                        </h6>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">عدد عمليات التوزيع</div>
                        <h5>{{ $totalDistributions }}</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">عمليات الاستلام المكتملة</div>
                        <h5 class="text-success">{{ $receivedDistributions }}</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">عمليات الانتظار</div>
                        <h5 class="text-warning">{{ $pendingDistributions }}</h5>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted mb-1">العمليات الملغاة</div>
                        <h5 class="text-danger">{{ $cancelledDistributions }}</h5>
                    </div>

                </div>

                @if($distributionCycle->notes)
                    <hr>

                    <div class="text-muted mb-2">ملاحظات الدورة</div>

                    <p class="mb-0">
                        {{ $distributionCycle->notes }}
                    </p>
                @endif

            </div>
        </div>

        <!-- Cycle Management Actions -->
        @if($isAdmin && in_array($distributionCycle->status, ['draft', 'active']))

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-cog me-1"></i>
                        إدارة دورة التوزيع
                    </h5>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>
                            <h6 class="fw-bold mb-1">التحكم في حالة الدورة</h6>

                            <p class="text-muted mb-0">
                                @if($distributionCycle->status === 'draft')
                                    الدورة ما زالت مسودة ولم تبدأ عمليات التوزيع.
                                @elseif($pendingDistributions > 0)
                                    توجد {{ $pendingDistributions }} عملية معلقة لم يتم استلامها بعد.
                                @else
                                    جميع عمليات التوزيع تمت معالجتها، ويمكن إكمال الدورة.
                                @endif
                            </p>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            @if($distributionCycle->status === 'active')

                                @if($canCompleteCycle)

                                    <form method="POST" action="{{ route('distribution-cycles.complete', $distributionCycle->id) }}"
                                        onsubmit="return confirm('هل أنت متأكد من إكمال دورة التوزيع؟ لن يمكن تسجيل استلامات جديدة بعد ذلك.');">

                                        @csrf

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-check-circle me-1"></i>
                                            إكمال الدورة
                                        </button>

                                    </form>

                                @else

                                    <button type="button" class="btn btn-secondary" disabled
                                        title="يجب معالجة جميع العمليات المعلقة أولاً">

                                        <i class="fas fa-lock me-1"></i>
                                        إكمال الدورة

                                    </button>

                                @endif

                            @endif

                            @if($canCancelCycle)

                                <form method="POST" action="{{ route('distribution-cycles.cancel', $distributionCycle->id) }}"
                                    onsubmit="return confirm('هل أنت متأكد من إلغاء الدورة؟ سيتم إلغاء جميع عمليات التوزيع المعلقة، مع الاحتفاظ بعمليات الاستلام السابقة.');">

                                    @csrf

                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-ban me-1"></i>
                                        إلغاء الدورة
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                    @if($distributionCycle->status === 'active' && $pendingDistributions > 0)
                        <hr>

                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            لا يمكن إكمال الدورة حالياً؛ توجد
                            <strong>{{ $pendingDistributions }}</strong>
                            عملية توزيع معلقة. يجب تسجيل استلامها أو إلغاؤها أولاً.
                        </div>
                    @endif

                </div>
            </div>

        @endif

        <!-- Completed / Cancelled Information -->
        @if($distributionCycle->status === 'completed')

            <div class="alert alert-primary mb-4">
                <i class="fas fa-check-circle me-1"></i>
                هذه الدورة مكتملة، ولا يمكن إجراء عمليات توزيع أو استلام جديدة.
            </div>

        @elseif($distributionCycle->status === 'cancelled')

            <div class="alert alert-danger mb-4">
                <i class="fas fa-ban me-1"></i>
                تم إلغاء هذه الدورة. تم الاحتفاظ بعمليات الاستلام السابقة وإلغاء العمليات المعلقة.
            </div>

        @endif

        <!-- Create Distribution Operations -->
        @if($canCreateDistributions)

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            قائمة المستفيدين معتمدة
                        </h5>

                        <p class="text-muted mb-0">
                            يمكنك إنشاء عمليات التوزيع للعائلات المعتمدة.
                            لن يتم خصم المخزون عند إنشاء العمليات.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('distribution-cycles.distributions.create', $distributionCycle->id) }}"
                        onsubmit="return confirm('هل تريد إنشاء عمليات التوزيع للعائلات المعتمدة؟');">

                        @csrf

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-box-open me-1"></i>
                            إنشاء عمليات التوزيع
                        </button>

                    </form>

                </div>

            </div>

        @endif

        <!-- Distribution Operations -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    عمليات التوزيع المرتبطة بالدورة
                </h5>
            </div>

            <div class="card-body">

                @if($distributions->isEmpty())

                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>

                        <h5>لا توجد عمليات توزيع مرتبطة بهذه الدورة</h5>

                        <p class="text-muted mb-0">
                            ستظهر هنا العائلات والطرود عند إنشاء عمليات التوزيع.
                        </p>
                    </div>

                @else

                    <div class="table-responsive">

                        <table class="table table-hover align-middle text-center">

                            <thead class="table-light">
                                <tr>
                                    <th>رقم العملية</th>
                                    <th>العائلة</th>
                                    <th>رقم العائلة</th>
                                    <th>الطرد الغذائي</th>
                                    <th>تاريخ التوزيع</th>
                                    <th>الحالة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($distributions as $distribution)

                                    <tr>

                                        <td>#{{ $distribution->id }}</td>

                                        <td>
                                            {{ $distribution->family->head_of_family ?? 'غير متوفر' }}
                                        </td>

                                        <td>
                                            {{ $distribution->family->family_number ?? '—' }}
                                        </td>

                                        <td>
                                            {{ $distribution->package->package_name ?? 'غير متوفر' }}
                                        </td>

                                        <td>
                                            {{ $distribution->distribution_date?->format('Y-m-d') ?? '—' }}
                                        </td>

                                        <td>

                                            @if($distribution->status === 'received')

                                                <span class="badge bg-success">
                                                    تم الاستلام
                                                </span>

                                            @elseif($distribution->status === 'pending')

                                                <span class="badge bg-warning text-dark">
                                                    قيد الانتظار
                                                </span>

                                            @else

                                                <span class="badge bg-danger">
                                                    ملغاة
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            @if($distribution->status === 'pending' && $distributionCycle->status === 'active')

                                                <form method="POST" action="{{ route('distributions.receive', $distribution->id) }}"
                                                    onsubmit="return confirm('هل أنت متأكد من تسجيل استلام الطرد لهذه العائلة؟ سيتم خصم طرد واحد من المخزون.');">

                                                    @csrf

                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check me-1"></i>
                                                        تسجيل الاستلام
                                                    </button>

                                                </form>

                                            @elseif($distribution->status === 'received')

                                                <span class="text-success">
                                                    <i class="fas fa-check-circle"></i>
                                                    مكتمل
                                                </span>

                                            @elseif($distribution->status === 'pending')

                                                <span class="text-muted">
                                                    لا يمكن تسجيل الاستلام
                                                </span>

                                            @else

                                                <span class="text-muted">
                                                    لا يوجد إجراء
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </div>
        </div>

    </div>
@endsection