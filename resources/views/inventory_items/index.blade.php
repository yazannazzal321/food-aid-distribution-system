@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>إدارة المخزون</h2>
                <p class="text-muted mb-0">عرض وإدارة المواد الخام والطرود الغذائية الجاهزة</p>
            </div>

            <a href="{{ route('inventory-items.create') }}" class="btn btn-primary">
                + إضافة صنف جديد
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @php
            $foodItems = $items->where('item_type', 'food_item');
            $readyPackages = $items->where('item_type', 'ready_package');
        @endphp

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">إجمالي الأصناف</h6>
                        <h3>{{ $items->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">المواد الغذائية الخام</h6>
                        <h3>{{ $foodItems->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">أنواع الطرود الجاهزة</h6>
                        <h3>{{ $readyPackages->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم الصنف</th>
                                <th>نوع الصنف</th>
                                <th>الكمية</th>
                                <th>الوحدة</th>
                                <th>تاريخ انتهاء الصلاحية</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>

                                    <td>
                                        {{ $item->item_name }}

                                        @if($item->item_type === 'ready_package')
                                            <div>
                                                <small class="text-muted">
                                                    مرتبط بالطرد:
                                                    {{ $item->aidPackage->package_name ?? 'غير محدد' }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->item_type === 'ready_package')
                                            <span class="badge bg-info text-dark">
                                                طرد غذائي جاهز
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                مادة غذائية خام
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>
                                            {{ number_format((float) $item->quantity, 2, '.', '') }}
                                        </strong>
                                    </td>

                                    <td>{{ $item->unit }}</td>

                                    <td>
                                        @if($item->expiry_date)
                                            {{ $item->expiry_date->format('Y-m-d') }}
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->item_type === 'food_item')
                                            <a href="{{ route('inventory-items.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                                تعديل
                                            </a>

                                            <form action="{{ route('inventory-items.destroy', $item->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الصنف؟');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    حذف
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary">
                                                يُدار عبر التجهيز والتوزيع
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        لا توجد أصناف في المخزون حاليًا.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    إجمالي الأصناف:
                    <strong>{{ $items->count() }}</strong>
                </div>

            </div>
        </div>

    </div>
@endsection