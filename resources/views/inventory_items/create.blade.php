@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>إضافة مادة خام جديدة</h2>
                <p class="text-muted mb-0">إضافة مواد غذائية منفصلة إلى مخزون المؤسسة</p>
            </div>

            <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
                العودة إلى المخزون
            </a>
        </div>

        <div class="alert alert-info">
            <strong>ملاحظة:</strong>
            هذه الصفحة مخصصة للمواد الخام مثل الأرز والسكر والزيت.
            لاستلام طرود جاهزة من جهة خارجية، سنوفر صفحة مستقلة لتسجيل الاستلام.
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('inventory-items.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">اسم المادة</label>
                        <input type="text" name="item_name" class="form-control" value="{{ old('item_name') }}"
                            placeholder="مثال: أرز أو سكر أو زيت" required>
                        @error('item_name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الكمية</label>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" min="0"
                            step="0.01" placeholder="مثال: 100" required>
                        @error('quantity')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الوحدة</label>
                        <select name="unit" class="form-select" required>
                            <option value="">اختر الوحدة</option>
                            @foreach(['كيلو', 'لتر', 'حبة', 'كرتونة', 'كيس'] as $unit)
                                <option value="{{ $unit }}" {{ old('unit') == $unit ? 'selected' : '' }}>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                        @error('unit')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ انتهاء الصلاحية (اختياري)</label>
                        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                        @error('expiry_date')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        حفظ المادة
                    </button>

                    <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
                        إلغاء
                    </a>

                </form>

            </div>
        </div>

    </div>
@endsection