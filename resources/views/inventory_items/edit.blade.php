@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>تعديل بيانات الصنف</h2>
            <p class="text-muted mb-0">تعديل بيانات الصنف الموجود في المخزون</p>
        </div>

        <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
            العودة إلى المخزون
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('inventory-items.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم الصنف</label>
                    <input
                        type="text"
                        name="item_name"
                        class="form-control"
                        value="{{ old('item_name', $item->item_name) }}"
                        required>
                    @error('item_name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع الصنف</label>
                    <select name="item_type" class="form-select" required>
                        <option value="food_item"
                            {{ old('item_type', $item->item_type) == 'food_item' ? 'selected' : '' }}>
                            مادة غذائية منفصلة
                        </option>

                        <option value="ready_package"
                            {{ old('item_type', $item->item_type) == 'ready_package' ? 'selected' : '' }}>
                            طرد غذائي جاهز
                        </option>
                    </select>
                    @error('item_type')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">الكمية</label>
                    <input
                        type="number"
                        name="quantity"
                        class="form-control"
                        value="{{ old('quantity', (int) $item->quantity) }}"
                        min="0"
                        step="0.01"
                        required>
                    @error('quantity')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">الوحدة</label>
                    <select name="unit" class="form-select" required>
                        <option value="">اختر الوحدة</option>

                        @foreach(['كيلو', 'لتر', 'حبة', 'كرتونة', 'طرد', 'كيس'] as $unit)
                        <option value="{{ $unit }}"
                            {{ old('unit', $item->unit) == $unit ? 'selected' : '' }}>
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
                    <input
                        type="date"
                        name="expiry_date"
                        class="form-control"
                        value="{{ old('expiry_date', $item->expiry_date ? $item->expiry_date->format('Y-m-d') : '') }}">
                    @error('expiry_date')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    حفظ التعديلات
                </button>

                <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
                    إلغاء
                </a>

            </form>

        </div>
    </div>

</div>
@endsection