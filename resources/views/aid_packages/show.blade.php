@extends('layouts.app')

@section('title', 'تفاصيل الطرد الغذائي')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>تفاصيل الطرد الغذائي</h2>
            <p class="text-muted mb-0">عرض بيانات الطرد والمواد الموجودة داخله</p>
        </div>

        <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
            العودة إلى الطرود
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">بيانات الطرد</h5>

            <div class="mb-3">
                <strong>اسم الطرد:</strong>
                {{ $package->package_name }}
            </div>

            <div>
                <strong>الوصف:</strong>
                {{ $package->description ?: 'لا يوجد وصف' }}
            </div>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">محتويات الطرد</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم المادة</th>
                            <th>الكمية داخل الطرد</th>
                            <th>الوحدة</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($package->packageItems as $index => $packageItem)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $packageItem->inventoryItem->item_name ?? 'مادة غير موجودة' }}</td>
                            <td>{{ number_format((float) $packageItem->quantity, 2) }}</td>
                            <td>{{ $packageItem->inventoryItem->unit ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-muted py-4">
                                لا توجد مواد مسجلة داخل هذا الطرد.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                عدد المواد:
                <strong>{{ $package->packageItems->count() }}</strong>
            </div>

        </div>
    </div>

</div>

@endsection