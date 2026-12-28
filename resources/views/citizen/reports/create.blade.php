<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تقديم بلاغ عن خطأ في البيانات</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6f5;
            font-family: Arial, sans-serif;
            color: #263b36;
        }

        .navbar-custom {
            background: #173b35;
            color: white;
            padding: 18px 0;
        }

        .main-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 15px;
        }

        .report-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .05);
        }

        .page-title {
            color: #173b35;
            font-weight: bold;
        }

        .btn-main {
            background: #173b35;
            color: white;
        }

        .btn-main:hover {
            background: #24564d;
            color: white;
        }

        .form-label {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <h5 class="mb-0">بوابة المواطن</h5>

            <a href="{{ route('citizen.dashboard') }}" class="btn btn-outline-light btn-sm">
                العودة للوحة المواطن
            </a>
        </div>
    </nav>

    <div class="main-container">

        <div class="report-card">

            <h3 class="page-title mb-3">تقديم بلاغ عن خطأ في البيانات</h3>

            <p class="text-muted mb-4">
                إذا وجدت خطأ في بيانات عائلتك، يمكنك إبلاغ الإدارة لمراجعته وتصحيحه.
            </p>

            <div class="alert alert-info">
                <strong>ملاحظة:</strong>
                تقديم البلاغ لا يؤدي إلى تعديل البيانات تلقائياً.
                ستتم مراجعة البلاغ من الإدارة أولاً.
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('citizen.reports.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">العائلة</label>

                    <input type="text" class="form-control"
                        value="{{ $family->head_of_family }} - عائلة رقم {{ $family->family_number }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفرد الذي توجد مشكلة في بياناته</label>

                    <select name="member_id" class="form-select">
                        <option value="">بيانات العائلة بشكل عام</option>

                        @foreach ($family->members as $member)
                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->full_name }} - {{ $member->national_id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع الخطأ</label>

                    <select name="field_name" class="form-select" required>
                        <option value="">اختر نوع الخطأ</option>

                        <option value="national_id" {{ old('field_name') == 'national_id' ? 'selected' : '' }}>
                            رقم الهوية غير صحيح
                        </option>

                        <option value="full_name" {{ old('field_name') == 'full_name' ? 'selected' : '' }}>
                            الاسم غير صحيح
                        </option>

                        <option value="birth_date" {{ old('field_name') == 'birth_date' ? 'selected' : '' }}>
                            تاريخ الميلاد غير صحيح
                        </option>

                        <option value="relationship" {{ old('field_name') == 'relationship' ? 'selected' : '' }}>
                            صلة القرابة غير صحيحة
                        </option>

                        <option value="address" {{ old('field_name') == 'address' ? 'selected' : '' }}>
                            عنوان العائلة غير صحيح
                        </option>

                        <option value="members_count" {{ old('field_name') == 'members_count' ? 'selected' : '' }}>
                            عدد أفراد الأسرة غير صحيح
                        </option>

                        <option value="other" {{ old('field_name') == 'other' ? 'selected' : '' }}>
                            خطأ آخر في البيانات
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">شرح المشكلة</label>

                    <textarea name="description" class="form-control" rows="4" minlength="10" maxlength="2000"
                        placeholder="اشرح الخطأ الموجود في البيانات..." required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">القيمة الصحيحة المقترحة (اختياري)</label>

                    <input type="text" name="suggested_value" class="form-control" maxlength="500"
                        value="{{ old('suggested_value') }}" placeholder="اكتب القيمة الصحيحة إن كنت تعرفها">
                </div>

                <div class="d-flex justify-content-between gap-2">

                    <a href="{{ route('citizen.dashboard') }}" class="btn btn-outline-secondary">
                        إلغاء
                    </a>

                    <button type="submit" class="btn btn-main px-4">
                        إرسال البلاغ
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>