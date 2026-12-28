@extends('layouts.app')

@section('title', 'سجل دفعات تجهيز الطرود')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">سجل دفعات تجهيز الطرود</h2>
                <p class="text-muted mb-0">
                    متابعة عمليات تجهيز الطرود والمواد الغذائية المستهلكة
                </p>
            </div>

            <a href="{{ route('package-preparation.index') }}" class="btn btn-primary">
                <i class="fas fa-box me-1"></i>
                تجهيز طرود جديدة
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">جميع دفعات التجهيز</h5>
            </div>

            <div class="card-body">

                @if($batches->isEmpty())

                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5>لا توجد دفعات تجهيز حتى الآن</h5>
                        <p class="text-muted">
                            ستظهر هنا عمليات تجهيز الطرود التي يتم تنفيذها.
                        </p>
                    </div>

                @else

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">

                            <thead class="table-light">
                                <tr>
                                    <th>رقم الدفعة</th>
                                    <th>اسم الطرد</th>
                                    <th>عدد الطرود</th>
                                    <th>المواد المستهلكة</th>
                                    <th>الحالة</th>
                                    <th>تاريخ التجهيز</th>
                                    <th>ملاحظات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($batches as $batch)
                                                <tr>
                                                    <td class="fw-bold">#{{ $batch->id }}</td>

                                                    <td>
                                                        {{ $batch->package->package_name ?? 'طرد غير موجود' }}
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-primary fs-6">
                                                            {{ number_format($batch->quantity) }}
                                                        </span>
                                                    </td>

                                                    <td class="text-start">
                                                        @forelse($batch->items as $item)
                                                            <div class="mb-1">
                                                                <span class="fw-semibold">
                                                                    {{ $item->inventoryItem->item_name ?? 'صنف غير موجود' }}
                                                                </span>
                                                                <span class="text-muted">
                                                                    — {{ number_format((float) $item->quantity_used, 2) }}
                                                                    {{ $item->inventoryItem->unit ?? '' }}
                                                                </span>
                                                            </div>
                                                        @empty
                                                            <span class="text-muted">لا توجد تفاصيل</span>
                                                        @endforelse
                                                    </td>

                                                    <td>
                                                        @if($batch->status === 'completed')
                                                            <span class="badge bg-success">مكتملة</span>
                                                        @elseif($batch->status === 'cancelled')
                                                            <span class="badge bg-danger">ملغاة</span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                {{ $batch->status }}
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        {{ $batch->created_at
                                    ? $batch->created_at->format('Y-m-d H:i')
                                    : '—' }}
                                                    </td>

                                                    <td>
                                                        {{ $batch->notes ?: '—' }}
                                                    </td>
                                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-3 text-muted">
                        إجمالي دفعات التجهيز: {{ $batches->count() }}
                    </div>

                @endif

            </div>
        </div>

    </div>
@endsection