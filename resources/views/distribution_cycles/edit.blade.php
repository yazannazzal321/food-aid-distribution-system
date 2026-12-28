@extends('layouts.app')

@section('title', 'تعديل دورة التوزيع')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold mb-1">تعديل دورة التوزيع</h2>
            <p class="text-muted mb-0">
                تعديل بيانات الدورة رقم #{{ $distributionCycle->id }}.
            </p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">بيانات الدورة</h5>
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

                <form action="{{ route('distribution-cycles.update', $distributionCycle->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="cycle_name" class="form-label fw-bold">
                                اسم الدورة <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="cycle_name" id="cycle_name" class="form-control"
                                value="{{ old('cycle_name', $distributionCycle->cycle_name) }}" maxlength="150" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="allocated_packages" class="form-label fw-bold">
                                عدد الطرود المخصصة <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="allocated_packages" id="allocated_packages" class="form-control"
                                value="{{ old('allocated_packages', $distributionCycle->allocated_packages) }}" min="0"
                                max="1000000" step="1" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">
                                تاريخ بداية الدورة <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ old('start_date', $distributionCycle->start_date?->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">
                                تاريخ نهاية الدورة
                            </label>

                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ old('end_date', $distributionCycle->end_date?->format('Y-m-d')) }}">

                            <small class="text-muted">
                                يمكنك تركه فارغًا إذا لم يتم تحديد موعد النهاية.
                            </small>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label fw-bold">
                                ملاحظات
                            </label>

                            <textarea name="notes" id="notes" class="form-control" rows="4"
                                maxlength="2000">{{ old('notes', $distributionCycle->notes) }}</textarea>
                        </div>

                    </div>

                    <div class="alert alert-info">
                        <strong>حالة الدورة:</strong>
                        <span class="badge bg-secondary">مسودة</span>

                        <p class="mb-0 mt-2">
                            يمكن تعديل بيانات الدورة ما دامت في حالة المسودة.
                        </p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('distribution-cycles.index') }}" class="btn btn-secondary">
                            رجوع
                        </a>

                        <button type="submit" class="btn btn-primary">
                            حفظ التعديلات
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