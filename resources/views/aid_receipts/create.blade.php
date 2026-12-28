@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>استلام المساعدات</h2>
                <p class="text-muted mb-0">
                    تسجيل المواد الخام والطرود الجاهزة الواردة للمؤسسة
                </p>
            </div>

            <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
                العودة إلى المخزون
            </a>
        </div>

        <div class="alert alert-info">
            يتم تحديث المخزون تلقائيًا مع حفظ بيانات الجهة المانحة وتاريخ الاستلام.
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                يرجى مراجعة البيانات المدخلة.
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('aid-receipts.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">نوع المساعدة</label>

                        <select id="receiptType" name="receipt_type" class="form-select" required>
                            <option value="food_item" {{ old('receipt_type', 'food_item') == 'food_item' ? 'selected' : '' }}>
                                مواد خام
                            </option>

                            <option value="ready_package" {{ old('receipt_type') == 'ready_package' ? 'selected' : '' }}>
                                طرود غذائية جاهزة
                            </option>
                        </select>

                        @error('receipt_type')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الصنف</label>

                        <select id="itemId" name="item_id" class="form-select" required>
                            <option value="">اختر الصنف</option>

                            @foreach($foodItems as $item)
                                <option value="{{ $item->id }}" data-type="food_item" {{ old('item_id') == $item->id && old('receipt_type', 'food_item') == 'food_item' ? 'selected' : '' }}>
                                    {{ $item->item_name }} ({{ $item->unit }})
                                </option>
                            @endforeach

                            @foreach($packages as $package)
                                <option value="{{ $package->id }}" data-type="ready_package" {{ old('item_id') == $package->id && old('receipt_type') == 'ready_package' ? 'selected' : '' }}>
                                    {{ $package->package_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('item_id')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الكمية المستلمة</label>

                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" min="0.01"
                            step="0.01" placeholder="أدخل الكمية" required>

                        @error('quantity')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الجهة المانحة</label>

                        <input type="text" name="donor_name" class="form-control" value="{{ old('donor_name') }}"
                            maxlength="150" placeholder="اسم المؤسسة أو الجهة المانحة" required>

                        @error('donor_name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ الاستلام</label>

                        <input type="date" name="received_date" class="form-control"
                            value="{{ old('received_date', now()->format('Y-m-d')) }}" required>

                        @error('received_date')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ملاحظات (اختياري)</label>

                        <textarea name="notes" class="form-control" rows="3"
                            placeholder="أي تفاصيل إضافية عن عملية الاستلام">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        حفظ عملية الاستلام
                    </button>

                    <a href="{{ route('inventory-items.index') }}" class="btn btn-secondary">
                        إلغاء
                    </a>

                </form>

            </div>
        </div>
    </div>

    <script>
        const receiptType = document.getElementById('receiptType');
        const itemSelect = document.getElementById('itemId');

        function filterItems() {
            const selectedType = receiptType.value;
            const currentValue = itemSelect.value;

            Array.from(itemSelect.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = option.dataset.type !== selectedType;
            });

            const selectedOption = itemSelect.options[itemSelect.selectedIndex];

            if (selectedOption && selectedOption.dataset.type !== selectedType) {
                itemSelect.value = '';
            }
        }

        receiptType.addEventListener('change', filterItems);

        filterItems();
    </script>
@endsection