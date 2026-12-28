@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">سجل المساعدات الواردة</h2>
                <p class="text-muted mb-0">عرض جميع عمليات استلام المساعدات المسجلة في النظام</p>
            </div>

            <a href="{{ route('aid-receipts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                تسجيل استلام جديد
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
                <h5 class="mb-0 fw-bold">عمليات الاستلام</h5>
            </div>

            <div class="card-body">

                @if($receipts->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5>لا توجد مساعدات واردة</h5>
                        <p class="text-muted">لم يتم تسجيل أي عمليات استلام حتى الآن.</p>
                    </div>
                @else

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>رقم الحركة</th>
                                    <th>اسم الصنف / الطرد</th>
                                    <th>النوع</th>
                                    <th>الكمية المستلمة</th>
                                    <th>الجهة المانحة</th>
                                    <th>تاريخ الاستلام</th>
                                    <th>ملاحظات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($receipts as $receipt)
                                                <tr>
                                                    <td>#{{ $receipt->id }}</td>

                                                    <td class="fw-semibold">
                                                        {{ $receipt->inventoryItem->item_name ?? 'صنف غير موجود' }}
                                                    </td>

                                                    <td>
                                                        @if(($receipt->inventoryItem->item_type ?? '') === 'ready_package')
                                                            <span class="badge bg-primary">طرد جاهز</span>
                                                        @else
                                                            <span class="badge bg-success">مادة خام</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        {{ number_format((float) $receipt->quantity, 2) }}
                                                        {{ ($receipt->inventoryItem->item_type ?? '') === 'ready_package'
                                    ? 'طرد'
                                    : ($receipt->inventoryItem->unit ?? '') }}
                                                    </td>

                                                    <td>{{ $receipt->donor_name ?? '—' }}</td>

                                                    <td>
                                                        {{ $receipt->received_date
                                    ? $receipt->received_date->format('Y-m-d')
                                    : '—' }}
                                                    </td>

                                                    <td>
                                                        {{ $receipt->notes ?: '—' }}
                                                    </td>
                                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-muted">
                        إجمالي عمليات الاستلام: {{ $receipts->count() }}
                    </div>

                @endif

            </div>
        </div>

    </div>
@endsection