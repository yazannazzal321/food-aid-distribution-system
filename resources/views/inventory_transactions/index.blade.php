
@extends('layouts.app')

@section('title', 'سجل حركات المخزون')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">سجل حركات المخزون</h2>
        <p class="text-muted mb-0">
            متابعة جميع عمليات الاستلام والاستهلاك والإنتاج والتوزيع.
        </p>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('inventory-transactions.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label">نوع الحركة</label>
                        <select name="type" class="form-select">
                            <option value="">جميع الحركات</option>
                            <option value="purchase" @selected(request('type') === 'purchase')>
                                استلام مساعدات
                            </option>
                            <option value="package_consumption" @selected(request('type') === 'package_consumption')>
                                استهلاك مواد للتجهيز
                            </option>
                            <option value="package_production" @selected(request('type') === 'package_production')>
                                إنتاج طرود جاهزة
                            </option>
                            <option value="distribution" @selected(request('type') === 'distribution')>
                                توزيع
                            </option>
                            <option value="adjustment" @selected(request('type') === 'adjustment')>
                                تسوية مخزون
                            </option>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">الصنف</label>
                        <select name="item_id" class="form-select">
                            <option value="">جميع الأصناف</option>
                            @foreach($inventoryItems as $item)
                                <option value="{{ $item->id }}"
                                    @selected((string) request('item_id') === (string) $item->id)>
                                    {{ $item->item_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            تصفية
                        </button>
                        <a href="{{ route('inventory-transactions.index') }}"
                           class="btn btn-outline-secondary">
                            إعادة
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">حركات المخزون المسجلة</h5>
        </div>

        <div class="card-body">

            @if($transactions->isEmpty())

                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                    <h5>لا توجد حركات مخزون</h5>
                    <p class="text-muted mb-0">
                        ستظهر هنا جميع الحركات المسجلة في النظام.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th>رقم الحركة</th>
                                <th>الصنف</th>
                                <th>نوع الحركة</th>
                                <th>الكمية</th>
                                <th>الجهة المانحة</th>
                                <th>رقم المرجع</th>
                                <th>التاريخ</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td class="fw-bold">#{{ $transaction->id }}</td>

                                    <td>
                                        {{ $transaction->inventoryItem->item_name ?? 'صنف غير موجود' }}
                                    </td>

                                    <td>
                                        @switch($transaction->transaction_type)

                                            @case('purchase')
                                                <span class="badge bg-success">استلام مساعدات</span>
                                                @break

                                            @case('package_consumption')
                                                <span class="badge bg-warning text-dark">استهلاك مواد</span>
                                                @break

                                            @case('package_production')
                                                <span class="badge bg-primary">إنتاج طرود</span>
                                                @break

                                            @case('distribution')
                                                <span class="badge bg-info text-dark">توزيع</span>
                                                @break

                                            @case('adjustment')
                                                <span class="badge bg-secondary">تسوية مخزون</span>
                                                @break

                                            @default
                                                <span class="badge bg-dark">
                                                    {{ $transaction->transaction_type }}
                                                </span>

                                        @endswitch
                                    </td>

                                    <td class="fw-semibold">
                                        {{ number_format((float) $transaction->quantity, 2) }}
                                        {{ $transaction->inventoryItem->unit ?? '' }}
                                    </td>

                                    <td>{{ $transaction->donor_name ?: '—' }}</td>

                                    <td>
                                        {{ $transaction->reference_id
                                            ? '#' . $transaction->reference_id
                                            : '—' }}
                                    </td>

                                    <td>
                                        {{ $transaction->created_at
                                            ? $transaction->created_at->format('Y-m-d H:i')
                                            : '—' }}
                                    </td>

                                    <td>{{ $transaction->notes ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="text-muted mt-3">
                    عدد الحركات المعروضة: {{ $transactions->count() }}
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
