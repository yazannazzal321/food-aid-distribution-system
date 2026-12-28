@extends('layouts.app')

@section('title', 'إدارة الطرود الغذائية')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>إدارة الطرود الغذائية</h2>
            <p class="text-muted mb-0">
                عرض وإدارة الطرود الغذائية ومكوناتها
            </p>
        </div>

        <a href="{{ route('aid-packages.create') }}" class="btn btn-primary">
            + إنشاء طرد جديد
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

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الطرد</th>
                            <th>الوصف</th>
                            <th>محتويات الطرد</th>
                            <th>عدد الأصناف</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($packages as $package)
                        <tr>
                            <td>{{ $package->id }}</td>

                            <td>
                                <strong>{{ $package->package_name }}</strong>
                            </td>

                            <td>
                                {{ $package->description ?? 'لا يوجد وصف' }}
                            </td>

                            <td>
                                @forelse($package->packageItems as $packageItem)
                                <div class="mb-1">
                                    {{ $packageItem->inventoryItem->item_name ?? 'صنف غير موجود' }}
                                    -
                                    {{ number_format((float) $packageItem->quantity, 0, '.', '') }}
                                    {{ $packageItem->inventoryItem->unit ?? '' }}
                                </div>
                                @empty
                                <span class="text-muted">
                                    لا توجد أصناف مضافة
                                </span>
                                @endforelse
                            </td>

                            <td>
                                {{ $package->packageItems->count() }}
                            </td>

                            <td>
                                {{-- زر التفاصيل --}}
                                <a href="{{ route('aid-packages.show', $package->id) }}"
                                    class="btn btn-sm btn-info text-white mb-1">
                                    التفاصيل
                                </a>

                                {{-- زر التعديل --}}
                                <a href="{{ route('aid-packages.edit', $package->id) }}"
                                    class="btn btn-sm btn-warning mb-1">
                                    تعديل
                                </a>

                                {{-- زر الحذف --}}
                                <form action="{{ route('aid-packages.destroy', $package->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الطرد الغذائي؟ لا يمكن التراجع عن هذه العملية.');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">
                                لا توجد طرود غذائية مسجلة حاليًا.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                إجمالي الطرود:
                <strong>{{ $packages->count() }}</strong>
            </div>

        </div>
    </div>

</div>

@endsection