<x-layouts::auth :title="'تسجيل الدخول'">

    <style>
        .login-form {
            direction: rtl;
            color: #173b35;
            font-family: Arial, sans-serif;
        }

        .login-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-heading h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #173b35;
        }

        .login-heading p {
            font-size: 14px;
            color: #718078;
            line-height: 1.8;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-field label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 700;
            color: #173b35;
        }

        .login-field input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 12px 14px;
            border: 1px solid #d8e0dc;
            border-radius: 9px;
            background: #fff;
            color: #173b35;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            direction: rtl;
        }

        .login-field input:focus {
            border-color: #28564d;
            box-shadow: 0 0 0 3px rgba(40, 86, 77, 0.12);
        }

        .login-field input::placeholder {
            color: #a0aaa5;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 24px;
            font-size: 14px;
            color: #53645c;
        }

        .login-remember input {
            width: 17px;
            height: 17px;
            accent-color: #173b35;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 9px;
            background: #173b35;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #28564d;
        }

        .login-error {
            background: #fff1f0;
            border: 1px solid #f2c5c1;
            color: #b42318;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .login-status {
            background: #edf7f0;
            color: #21633d;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }
    </style>

    <div class="login-form">

        <div class="login-heading">
            <h2>تسجيل الدخول إلى النظام</h2>
            <p>
                أدخل رقمك الوطني وكلمة المرور للوصول إلى نظام
                إدارة توزيع المساعدات الغذائية.
            </p>
        </div>

        @if (session('status'))
            <div class="login-status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="login-error">
                <strong>تعذر تسجيل الدخول:</strong>

                <ul style="margin: 8px 0 0; padding-right: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="login-field">
                <label for="national_id">رقم الهوية</label>

                <input id="national_id" type="text" name="national_id" value="{{ old('national_id') }}"
                    placeholder="أدخل رقم الهوية" autocomplete="username" required autofocus>
            </div>

            <div class="login-field">
                <label for="password">كلمة المرور</label>

                <input id="password" type="password" name="password" placeholder="أدخل كلمة المرور"
                    autocomplete="current-password" required>
            </div>

            <label class="login-remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>

                تذكر تسجيل الدخول
            </label>

            <button type="submit" class="login-button">
                تسجيل الدخول
            </button>

        </form>

    </div>

</x-layouts::auth>