<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    @include('partials.head')

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #173b35, #102e29);
            font-family: Arial, sans-serif;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.22);
            color: #173b35;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #e8f1ed;
            color: #173b35;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }

        .brand h2 {
            color: #173b35;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand p {
            color: #718078;
            font-size: 14px;
            margin: 0;
            line-height: 1.7;
        }

        .auth-card input {
            border-radius: 9px;
        }

        .auth-footer {
            text-align: center;
            color: #87948e;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-page">

        <div class="auth-wrapper">

            <div class="auth-card">

                <div class="brand">

                    <div class="brand-icon">
                        📦
                    </div>

                    <h2>Food Aid System</h2>

                    <p>
                        نظام إدارة توزيع المساعدات الغذائية
                    </p>

                </div>

                {{ $slot }}

                <div class="auth-footer">
                    جميع الحقوق محفوظة - Food Aid System
                </div>

            </div>

        </div>

    </div>

    @persist('toast')
    <flux:toast.group>
        <flux:toast />
    </flux:toast.group>
    @endpersist

    @fluxScripts

</body>

</html>