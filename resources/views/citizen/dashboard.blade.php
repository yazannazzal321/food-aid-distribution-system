<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>بوابة المواطن</title>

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
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 15px;
        }

        .welcome-card {
            background: #173b35;
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        }

        .info-label {
            color: #7b8984;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-value {
            color: #173b35;
            font-size: 21px;
            font-weight: bold;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        }

        .section-title {
            color: #173b35;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-logout {
            border: 1px solid white;
            color: white;
        }

        .btn-logout:hover {
            background: white;
            color: #173b35;
        }

        .report-card {
            background: #ffffff;
            border: 1px solid #e5ece9;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .report-icon {
            width: 45px;
            height: 45px;
            background: #eaf2ef;
            color: #173b35;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .btn-report {
            background: #173b35;
            color: white;
            border: 1px solid #173b35;
            padding: 10px 18px;
        }

        .btn-report:hover {
            background: #24564d;
            color: white;
        }

        .btn-reports-list {
            background: white;
            color: #173b35;
            border: 1px solid #173b35;
            padding: 10px 18px;
        }

        .btn-reports-list:hover {
            background: #edf3f1;
            color: #173b35;
        }
    </style>
</head>

<body>

    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <h5 class="mb-0">بوابة المواطن - المساعدات الغذائية</h5>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout btn-sm">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <div class="main-container">

        <div class="welcome-card">
            <h3 class="mb-2">
                مرحباً، {{ auth()->user()->full_name }}
            </h3>

            <p class="mb-0">
                يمكنك من خلال هذه الصفحة متابعة بيانات عائلتك وحالة المساعدات.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (!$family)

            <div class="alert alert-warning">
                لا توجد عائلة مرتبطة بحسابك حالياً.
                يرجى مراجعة إدارة النظام للتحقق من بيانات الحساب.
            </div>

        @else

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">رقم العائلة</div>
                        <div class="info-value">
                            {{ $family->family_number }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">رب الأسرة</div>
                        <div class="info-value">
                            {{ $family->head_of_family }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">عدد أفراد الأسرة</div>
                        <div class="info-value">
                            {{ $family->total_members_count }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">عدد الأطفال</div>
                        <div class="info-value">
                            {{ $family->children_count }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">عدد كبار السن</div>
                        <div class="info-value">
                            {{ $family->elderly_count }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-label">حالة العائلة</div>
                        <div class="info-value">
                            {{ $family->status === 'active' ? 'نشطة' : $family->status }}
                        </div>
                    </div>
                </div>

            </div>

            <div class="section-card">

                <h5 class="section-title">أفراد الأسرة</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>رقم الهوية</th>
                                <th>صلة القرابة</th>
                                <th>تاريخ الميلاد</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($family->members as $index => $member)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $member->full_name }}</td>
                                    <td>{{ $member->national_id }}</td>
                                    <td>{{ $member->relationship }}</td>
                                    <td>
                                        {{ $member->birth_date?->format('Y-m-d') ?? 'غير متوفر' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">لا يوجد أفراد مسجلون.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            <div class="section-card">

                <h5 class="section-title">سجل المساعدات</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>الدورة</th>
                                <th>الطرد</th>
                                <th>تاريخ التوزيع</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($family->distributions as $index => $distribution)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $distribution->cycle?->cycle_name ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        {{ $distribution->package?->package_name ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        {{ $distribution->distribution_date?->format('Y-m-d') ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        @if ($distribution->status === 'received')
                                            <span class="badge bg-success">تم الاستلام</span>
                                        @elseif ($distribution->status === 'pending')
                                            <span class="badge bg-warning text-dark">بانتظار الاستلام</span>
                                        @elseif ($distribution->status === 'cancelled')
                                            <span class="badge bg-danger">ملغى</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $distribution->status }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        لا توجد مساعدات مسجلة لعائلتك حتى الآن.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            {{-- الإبلاغ عن أخطاء البيانات --}}

            <div class="section-card">

                <h5 class="section-title">الإبلاغ عن أخطاء البيانات</h5>

                <p class="text-muted mb-4">
                    إذا لاحظت وجود خطأ في بيانات عائلتك أو أحد أفرادها،
                    يمكنك إرسال بلاغ للإدارة لمراجعته وتصحيحه.
                </p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="report-card">

                            <div class="report-icon">
                                ⚠️
                            </div>

                            <h6 class="fw-bold mb-2">
                                تقديم بلاغ جديد
                            </h6>

                            <p class="text-muted small mb-3">
                                الإبلاغ عن خطأ في الاسم أو رقم الهوية
                                أو تاريخ الميلاد أو أي بيانات أخرى.
                            </p>

                            <a href="{{ route('citizen.reports.create') }}" class="btn btn-report">
                                + تقديم بلاغ
                            </a>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="report-card">

                            <div class="report-icon">
                                📋
                            </div>

                            <h6 class="fw-bold mb-2">
                                متابعة بلاغاتي
                            </h6>

                            <p class="text-muted small mb-3">
                                متابعة حالة البلاغات السابقة
                                والاطلاع على رد الإدارة.
                            </p>

                            <a href="{{ route('citizen.reports.index') }}" class="btn btn-reports-list">
                                عرض بلاغاتي
                            </a>

                        </div>
                    </div>

                </div>

                <div class="alert alert-light border mt-4 mb-0">
                    <small class="text-muted">
                        ملاحظة: إرسال البلاغ لا يؤدي إلى تعديل البيانات تلقائياً.
                        تتم مراجعة البلاغ من الإدارة قبل اعتماد أي تعديل.
                    </small>
                </div>

            </div>

        @endif

    </div>

</body>

</html>