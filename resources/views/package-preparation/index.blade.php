@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="mb-4">
            <h2>تجهيز الطرود الغذائية</h2>
            <p class="text-muted mb-0">
                تجهيز الطرود وخصم المواد المستخدمة من المخزون تلقائيًا
            </p>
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

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>تعذر تنفيذ العملية:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">بيانات التجهيز</h5>

                <form action="{{ route('package-preparation.store') }}" method="POST" id="preparationForm">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">اختر الطرد الغذائي</label>

                            <select name="package_id" id="packageSelect" class="form-select" required>

                                <option value="">-- اختر الطرد --</option>

                                @foreach($packages as $package)
                                    <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                        {{ $package->package_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">عدد الطرود المراد تجهيزها</label>

                            <input type="number" name="quantity" id="packageQuantity" class="form-control" min="1"
                                max="10000" step="1" value="{{ old('quantity', 1) }}" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">ملاحظات (اختياري)</label>

                            <textarea name="notes" class="form-control" rows="2" maxlength="1000"
                                placeholder="أدخل أي ملاحظات حول عملية التجهيز">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <hr>

                    <h5 class="mb-3">تفاصيل المواد المطلوبة</h5>

                    <div id="emptyMessage" class="alert alert-info">
                        اختر الطرد الغذائي لعرض مكوناته.
                    </div>

                    <div id="componentsContainer" style="display:none;">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>اسم المادة</th>
                                        <th>الكمية في الطرد الواحد</th>
                                        <th>الكمية المطلوبة</th>
                                        <th>المتوفر في المخزون</th>
                                        <th>حالة المخزون</th>
                                    </tr>
                                </thead>

                                <tbody id="componentsBody"></tbody>

                            </table>
                        </div>

                        <div id="stockWarning" class="alert alert-danger" style="display:none;">
                            بعض المواد غير متوفرة بالكمية المطلوبة.
                        </div>

                        <div id="stockSuccess" class="alert alert-success" style="display:none;">
                            الكميات المطلوبة متوفرة في المخزون.
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">

                        <a href="{{ route('aid-packages.index') }}" class="btn btn-secondary">
                            رجوع
                        </a>

                        <button type="submit" id="submitButton" class="btn btn-primary" disabled>
                            تأكيد تجهيز الطرود
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script type="application/json"
        id="package-data">{!! json_encode($packageData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const packages = JSON.parse(
                document.getElementById('package-data').textContent
            );

            console.log('Package Data:', packages);

            const packageSelect = document.getElementById('packageSelect');
            const packageQuantity = document.getElementById('packageQuantity');
            const componentsContainer = document.getElementById('componentsContainer');
            const componentsBody = document.getElementById('componentsBody');
            const emptyMessage = document.getElementById('emptyMessage');
            const stockWarning = document.getElementById('stockWarning');
            const stockSuccess = document.getElementById('stockSuccess');
            const submitButton = document.getElementById('submitButton');
            const preparationForm = document.getElementById('preparationForm');

            function updatePreparationDetails() {

                const selectedId = parseInt(packageSelect.value);
                const selectedPackage = packages.find(p => p.id === selectedId);
                const quantity = Number(packageQuantity.value);

                componentsBody.innerHTML = '';

                stockWarning.style.display = 'none';
                stockSuccess.style.display = 'none';

                if (!selectedPackage) {
                    componentsContainer.style.display = 'none';
                    emptyMessage.style.display = 'block';
                    submitButton.disabled = true;
                    return;
                }

                emptyMessage.style.display = 'none';
                componentsContainer.style.display = 'block';

                if (!selectedPackage.items.length) {
                    componentsBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-danger">
                            هذا الطرد لا يحتوي على مكونات.
                        </td>
                    </tr>
                `;

                    submitButton.disabled = true;
                    return;
                }

                if (!Number.isInteger(quantity) || quantity < 1 || quantity > 10000) {
                    componentsBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-danger">
                            أدخل عددًا صحيحًا من 1 إلى 10000.
                        </td>
                    </tr>
                `;

                    submitButton.disabled = true;
                    return;
                }

                let allAvailable = true;

                selectedPackage.items.forEach(item => {

                    const required = item.quantity * quantity;

                    const isValidType = item.item_type === 'food_item';

                    const available = item.available >= required && isValidType;

                    if (!available) {
                        allAvailable = false;
                    }

                    const status = !isValidType
                        ? '<span class="badge bg-danger">نوع غير صالح</span>'
                        : available
                            ? '<span class="badge bg-success">متوفر</span>'
                            : '<span class="badge bg-danger">غير كافٍ</span>';

                    componentsBody.innerHTML += `
                    <tr>
                        <td>${escapeHtml(item.name)}</td>
                        <td>${formatNumber(item.quantity)} ${escapeHtml(item.unit)}</td>
                        <td>${formatNumber(required)} ${escapeHtml(item.unit)}</td>
                        <td>${formatNumber(item.available)} ${escapeHtml(item.unit)}</td>
                        <td>${status}</td>
                    </tr>
                `;
                });

                if (allAvailable) {
                    stockSuccess.style.display = 'block';
                } else {
                    stockWarning.style.display = 'block';
                }

                submitButton.disabled = !allAvailable;
            }

            function formatNumber(value) {
                return Number(value).toLocaleString('en-US', {
                    maximumFractionDigits: 2
                });
            }

            function escapeHtml(value) {
                return String(value).replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }

            packageSelect.addEventListener('change', updatePreparationDetails);

            packageQuantity.addEventListener('input', updatePreparationDetails);

            preparationForm.addEventListener('submit', function (event) {

                if (submitButton.disabled) {
                    event.preventDefault();
                    return;
                }

                const confirmed = confirm(
                    'هل أنت متأكد من تجهيز هذه الكمية؟ سيتم خصم المواد الخام من المخزون وإضافة الطرود الجاهزة.'
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            });

            updatePreparationDetails();

        });
    </script>

@endsection