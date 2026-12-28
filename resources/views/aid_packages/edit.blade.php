@extends('layouts.app')

@section('title', 'تعديل الطرد الغذائي')

@section('content')

@php
$oldItems = old('items');

$currentItems = $oldItems ?? $package->packageItems->map(function ($item) {
return [
'inventory_item_id' => $item->inventory_item_id,
'quantity' => $item->quantity,
];
})->toArray();
@endphp

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>تعديل الطرد الغذائي</h2>
            <p class="text-muted mb-0">
                تعديل بيانات الطرد والمواد الموجودة داخله
            </p>
        </div>

        <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
            العودة إلى الطرود
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('aid-packages.update', $package->id) }}" method="POST">
                @csrf
                @method('PUT')

                <h5 class="mb-3">بيانات الطرد</h5>

                <div class="mb-3">
                    <label class="form-label">اسم الطرد</label>

                    <input
                        type="text"
                        name="package_name"
                        class="form-control"
                        value="{{ old('package_name', $package->package_name) }}"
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
                        rows="3">{{ old('description', $package->description) }}</textarea>

                    @error('description')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">محتويات الطرد</h5>

                    <button type="button" id="add-item" class="btn btn-outline-primary">
                        + إضافة مادة
                    </button>
                </div>

                <div id="items-container" data-next-index="{{ count($currentItems) }}">

                    @foreach($currentItems as $index => $packageItem)

                    <div class="row g-3 align-items-end mb-3 item-row">

                        <div class="col-md-7">
                            <label class="form-label">المادة الغذائية</label>

                            <select
                                name="items[{{ $index }}][inventory_item_id]"
                                class="form-select"
                                required>

                                <option value="">اختر المادة الغذائية</option>

                                @foreach($inventoryItems as $item)
                                @if($item->item_type === 'food_item')
                                <option
                                    value="{{ $item->id }}"
                                    {{ (string) $packageItem['inventory_item_id'] === (string) $item->id ? 'selected' : '' }}>

                                    {{ $item->item_name }}
                                    (المتوفر: {{ number_format((float) $item->quantity, 0, '.', '') }} {{ $item->unit }})

                                </option>
                                @endif
                                @endforeach

                            </select>

                            @error("items.$index.inventory_item_id")
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الكمية داخل الطرد</label>

                            <input
                                type="number"
                                name="items[{{ $index }}][quantity]"
                                class="form-control"
                                min="1"
                                step="1"
                                value="{{ old("items.$index.quantity", (int) $packageItem['quantity']) }}"
                                required>

                            @error("items.$index.quantity")
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2">
                            <button
                                type="button"
                                class="btn btn-danger w-100 remove-item"
                                {{ count($currentItems) === 1 ? 'disabled' : '' }}>
                                حذف
                            </button>
                        </div>

                    </div>

                    @endforeach

                </div>

                @error('items')
                <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                <hr>

                <button type="submit" class="btn btn-success">
                    حفظ التعديلات
                </button>

                <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
                    إلغاء
                </a>

            </form>

        </div>
    </div>

</div>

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
            <button type="button" class="btn btn-danger w-100 remove-item">
                حذف
            </button>
        </div>

    </div>

</template>

<script>
    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');

    let itemIndex = Number(container.dataset.nextIndex);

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