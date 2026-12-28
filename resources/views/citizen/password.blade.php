<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تغيير كلمة المرور</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .password-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .password-card h3 {
            color: #173b35;
            font-weight: bold;
        }

        .btn-main {
            background: #173b35;
            color: white;
            width: 100%;
            padding: 11px;
        }

        .btn-main:hover {
            background: #24564d;
            color: white;
        }
    </style>
</head>

<body>

    <div class="password-card">

        <h3 class="text-center mb-3">تغيير كلمة المرور</h3>

        <p class="text-muted text-center mb-4">
            يجب تغيير كلمة المرور الأولية قبل متابعة استخدام النظام.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('citizen.password.update') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">كلمة المرور الجديدة</label>
                <input type="password" name="password" class="form-control" minlength="8" required
                    autocomplete="new-password">
            </div>

            <div class="mb-4">
                <label class="form-label">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="form-control" minlength="8" required
                    autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-main">
                حفظ كلمة المرور
            </button>
        </form>

    </div>

</body>

</html>