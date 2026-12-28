@extends('layouts.app')

@section('title', 'إنشاء دورة توزيع جديدة')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold mb-1">إنشاء دورة توزيع جديدة</h2>
            <p class="text-muted mb-0">
                أدخل بيانات الدورة واختر الطرد الغذائي المخصص لها.
            </p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">بيانات دورة التوزيع</h5>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>يرجى مراجعة الأخطاء التالية:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('distribution-cycles.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="cycle_name" class="form-label fw-bold">
                                اسم الدورة <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="cycle_name" id="cycle_name" class="form-control"
                                value="{{ old('cycle_name') }}" placeholder="مثال: دورة توزيع المساعدات الأولى"
                                maxlength="150" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="package_id" class="form-label fw-bold">
                                الطرد الغذائي <span class="text-danger">*</span>
                            </label>

                            <select name="package_id" id="package_id" class="form-select" required>
                                <option value="">اختر الطرد الغذائي</option>

                                @foreach($packages as $package)
                                    @php
                                        $readyItem = $package->inventoryItems->first();
                                    @endphp

                                    <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                        {{ $package->package_name }}
                                        — المتوفر: {{ number_format($readyItem->quantity ?? 0, 2) }}
                                        {{ $readyItem->unit ?? 'طرد' }}
                                    </option>
                                @endforeach
                            </select>

                            @if($packages->isEmpty())
                                <small class="text-danger">
                                    لا توجد طرود جاهزة مرتبطة بالمخزون حاليًا.
                                </small>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="allocated_packages" class="form-label fw-bold">
                                عدد الطرود المخصصة <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="allocated_packages" id="allocated_packages" class="form-control"
                                value="{{ old('allocated_packages', 0) }}" min="0" max="1000000" step="1" required>

                            <small class="text-muted">
                                عدد الطرود المرصودة لهذه الدورة.
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">
                                تاريخ بداية الدورة <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ old('start_date') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">
                                تاريخ نهاية الدورة
                            </label>

                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ old('end_date') }}">

                            <small class="text-muted">
                                يمكنك تركه فارغًا إذا لم يتم تحديد موعد النهاية.
                            </small>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label fw-bold">
                                ملاحظات
                            </label>

                            <textarea name="notes" id="notes" class="form-control" rows="4" maxlength="2000"
                                placeholder="أدخل أي ملاحظات خاصة بدورة التوزيع...">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <div class="alert alert-info">
                        <strong>حالة الدورة:</strong>
                        <span class="badge bg-secondary">مسودة</span>

                        <p class="mb-0 mt-2">
                            سيتم إنشاء الدورة كمسودة، ولن تبدأ عمليات التوزيع
                            إلا بعد تفعيلها لاحقًا.
                        </p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('distribution-cycles.index') }}" class="btn btn-secondary">
                            رجوع
                        </a>

                        <button type="submit" class="btn btn-primary" {{ $packages->isEmpty() ? 'disabled' : '' }}>
                            إنشاء دورة التوزيع
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        startDate.addEventListener('change', function () {
            endDate.min = this.value;

            if (endDate.value && endDate.value < this.value) {
                endDate.value = '';
            }
        });

        if (startDate.value) {
            endDate.min = startDate.value;
        }
    </script>
@endsection