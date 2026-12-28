@extends('layouts.app')

@section('title', 'إنشاء طرد غذائي جديد')

@section('content')

<div class="container-fluid">

    <!-- عنوان الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>إنشاء طرد غذائي جديد</h2>
            <p class="text-muted mb-0">
                تحديد اسم الطرد والمواد الغذائية الموجودة داخله
            </p>
        </div>

        <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
            العودة إلى الطرود
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ url('/aid-packages') }}" method="POST">
                @csrf

                <!-- بيانات الطرد -->
                <h5 class="mb-3">بيانات الطرد</h5>

                <div class="mb-3">
                    <label class="form-label">اسم الطرد</label>
                    <input
                        type="text"
                        name="package_name"
                        class="form-control"
                        placeholder="مثال: طرد غذائي أساسي"
                        value="{{ old('package_name') }}"
                        required>
                    @error('package_name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">وصف الطرد</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="وصف مختصر لمحتويات الطرد">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <!-- محتويات الطرد -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">محتويات الطرد</h5>

                    <button type="button" id="add-item" class="btn btn-outline-primary">
                        + إضافة مادة
                    </button>
                </div>

                <div id="items-container">

                    <!-- أول مادة -->
                    <div class="row g-3 align-items-end mb-3 item-row">

                        <div class="col-md-7">
                            <label class="form-label">المادة الغذائية</label>

                            <select
                                name="items[0][inventory_item_id]"
                                class="form-select"
                                required>

                                <option value="">اختر المادة الغذائية</option>

                                @foreach($inventoryItems as $item)
                                @if($item->item_type === 'food_item')
                                <option value="{{ $item->id }}">
                                    {{ $item->item_name }}
                                    (المتوفر: {{ number_format((float) $item->quantity, 0, '.', '') }} {{ $item->unit }})
                                </option>
                                @endif
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الكمية داخل الطرد</label>

                            <input
                                type="number"
                                name="items[0][quantity]"
                                class="form-control"
                                min="1"
                                step="1"
                                placeholder="مثال: 5"
                                required>
                        </div>

                        <div class="col-md-2">
                            <button
                                type="button"
                                class="btn btn-danger w-100 remove-item"
                                disabled>
                                حذف
                            </button>
                        </div>

                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        حفظ الطرد
                    </button>

                    <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
                        إلغاء
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- قالب إضافة مادة جديدة -->
<template id="item-template">
    <div class="row g-3 align-items-end mb-3 item-row">

        <div class="col-md-7">
            <label class="form-label">المادة الغذائية</label>

            <select
                name="items[__INDEX__][inventory_item_id]"
                class="form-select"
                required>

                <option value="">اختر المادة الغذائية</option>

                @foreach($inventoryItems as $item)
                @if($item->item_type === 'food_item')
                <option value="{{ $item->id }}">
                    {{ $item->item_name }}
                    (المتوفر: {{ number_format((float) $item->quantity, 0, '.', '') }} {{ $item->unit }})
                </option>
                @endif
                @endforeach

            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">الكمية داخل الطرد</label>

            <input
                type="number"
                name="items[__INDEX__][quantity]"
                class="form-control"
                min="1"
                step="1"
                placeholder="مثال: 5"
                required>
        </div>

        <div class="col-md-2">
            <button
                type="button"
                class="btn btn-danger w-100 remove-item">
                حذف
            </button>
        </div>

    </div>
</template>

<script>
    let itemIndex = 1;

    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');

    document.getElementById('add-item').addEventListener('click', function() {
        const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);

        container.insertAdjacentHTML('beforeend', html);

        itemIndex++;
        updateRemoveButtons();
    });

    container.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.item-row').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const rows = container.querySelectorAll('.item-row');

        rows.forEach(function(row) {
            const button = row.querySelector('.remove-item');
            button.disabled = rows.length === 1;
        });
    }
</script>

@endsection