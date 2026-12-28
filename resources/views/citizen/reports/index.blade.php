<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>بلاغاتي</title>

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

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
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
    </style>
</head>

<body>

<nav class="navbar-custom">
    <div class="container d-flex justify-content-between align-items-center">
        <h5 class="mb-0">بوابة المواطن</h5>

        <a href="{{ route('citizen.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            العودة للوحة المواطن
        </a>
    </div>
</nav>

<div class="main-container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">بلاغاتي</h3>
            <p class="text-muted mb-0">متابعة البلاغات المقدمة بشأن بيانات الأسرة.</p>
        </div>

        <a href="{{ route('citizen.reports.create') }}" class="btn btn-main">
            + تقديم بلاغ جديد
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="content-card">

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-light">
                    <tr>
                        <th>رقم البلاغ</th>
                        <th>الفرد</th>
                        <th>نوع الخطأ</th>
                        <th>تاريخ التقديم</th>
                        <th>الحالة</th>
                        <th>رد الإدارة</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>#{{ $report->id }}</td>

                            <td>
                                {{ $report->member?->full_name ?? 'بيانات العائلة' }}
                            </td>

                            <td>
                                @switch($report->field_name)
                                    @case('national_id')
                                        رقم الهوية
                                        @break
                                    @case('full_name')
                                        الاسم
                                        @break
                                    @case('birth_date')
                                        تاريخ الميلاد
                                        @break
                                    @case('relationship')
                                        صلة القرابة
                                        @break
                                    @case('address')
                                        العنوان
                                        @break
                                    @case('members_count')
                                        عدد أفراد الأسرة
                                        @break
                                    @default
                                        خطأ آخر
                                @endswitch
                            </td>

                            <td>
                                {{ $report->created_at?->format('Y-m-d') }}
                            </td>

                            <td>
                                @switch($report->status)
                                    @case('pending')
                                        <span class="badge bg-secondary">جديد</span>
                                        @break
                                    @case('in_review')
                                        <span class="badge bg-primary">قيد المراجعة</span>
                                        @break
                                    @case('needs_info')
                                        <span class="badge bg-warning text-dark">يحتاج معلومات</span>
                                        @break
                                    @case('approved')
                                        <span class="badge bg-info text-dark">مقبول</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger">مرفوض</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-success">مكتمل</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">غير معروف</span>
                                @endswitch
                            </td>

                            <td>
                                {{ $report->admin_response ?? 'لا يوجد رد حتى الآن' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">
                                لم تقدم أي بلاغات حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $reports->links() }}
        </div>

    </div>

</div>

</body>
</html>
