<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Food Aid System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #173b35;
            color: white;
            padding: 25px 15px;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a,
        .sidebar .dropdown-toggle {
            display: block;
            width: 100%;
            color: #e5eeee;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            background: none;
            border: none;
            text-align: right;
            transition: background-color 0.2s, color 0.2s, border-color 0.2s;
        }

        /* Hover Effect */
        .sidebar a:hover,
        .sidebar .dropdown-toggle:hover {
            background-color: #21483f;
            color: white;
        }

        /* Active Link */
        .sidebar a.active {
            background-color: #28564d;
            color: white;
            border-right: 3px solid #8bc7a5;
        }

        .sidebar .submenu {
            padding-right: 15px;
            border-right: 2px solid #47766b;
            margin: 0 5px 10px 0;
        }

        .sidebar .submenu a {
            font-size: 14px;
            padding: 10px;
        }

        .sidebar .section-title {
            color: #a8c5bd;
            font-size: 12px;
            margin: 22px 12px 10px;
            font-weight: bold;
        }

        .sidebar .menu-icon {
            margin-left: 8px;
        }

        .main-content {
            padding: 30px;
            min-height: 100vh;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <aside class="col-md-2 sidebar">

                <h4>Food Aid System</h4>

                {{-- الرئيسية --}}
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">⌂</span>
                    الرئيسية
                </a>


                {{-- إدارة العائلات --}}
                <button class="dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#familiesMenu"
                    aria-expanded="{{ request()->routeIs('families.*', 'family-members.*', 'family-validation.*') ? 'true' : 'false' }}">

                    <span></span>
                    العائلات
                    <span class="float-start"></span>
                </button>

                <div class="collapse {{ request()->routeIs('families.*', 'family-members.*', 'family-validation.*') ? 'show' : '' }}"
                    id="familiesMenu">

                    <div class="submenu">

                        <a href="{{ route('families.index') }}"
                            class="{{ request()->routeIs('families.index', 'families.show', 'families.edit') ? 'active' : '' }}">
                            عرض العائلات
                        </a>

                        <a href="{{ route('families.create') }}"
                            class="{{ request()->routeIs('families.create') ? 'active' : '' }}">
                            إضافة عائلة
                        </a>

                        <a href="{{ route('family-members.index') }}"
                            class="{{ request()->routeIs('family-members.*') ? 'active' : '' }}">
                            أفراد العائلات
                        </a>

                        {{-- التدقيق الذكي للعائلات - Admin فقط --}}
                        @if(auth()->user()->role === 'admin')

                            <a href="{{ route('family-validation.index') }}"
                                class="{{ request()->routeIs('family-validation.index') ? 'active' : '' }}">
                                <span class="menu-icon"></span>
                                التدقيق الذكي للعائلات
                            </a>

                            {{-- سجل تدقيق العائلات --}}
                            <a href="{{ route('family-validation.audit-history') }}"
                                class="{{ request()->routeIs('family-validation.audit-history') ? 'active' : '' }}">
                                <span class="menu-icon"></span>
                                سجل تدقيق العائلات
                            </a>

                        @endif

                    </div>
                </div>


                {{-- إدارة المخزون --}}
                <button class="dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#inventoryMenu"
                    aria-expanded="{{ request()->routeIs('inventory-items.*', 'inventory-transactions.*') ? 'true' : 'false' }}">

                    <span></span>
                    المخزون
                    <span class="float-start"></span>
                </button>

                <div class="collapse {{ request()->routeIs('inventory-items.*', 'inventory-transactions.*') ? 'show' : '' }}"
                    id="inventoryMenu">

                    <div class="submenu">

                        <a href="{{ route('inventory-items.index') }}"
                            class="{{ request()->routeIs('inventory-items.*') ? 'active' : '' }}">
                            عرض المخزون
                        </a>

                        <a href="{{ route('inventory-transactions.index') }}"
                            class="{{ request()->routeIs('inventory-transactions.*') ? 'active' : '' }}">
                            سجل حركات المخزون
                        </a>

                    </div>
                </div>


                {{-- الطرود الغذائية --}}
                <button class="dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#packagesMenu"
                    aria-expanded="{{ request()->routeIs('aid-packages.*', 'package-preparation.*') ? 'true' : 'false' }}">

                    <span></span>
                    الطرود الغذائية
                    <span class="float-start"></span>
                </button>

                <div class="collapse {{ request()->routeIs('aid-packages.*', 'package-preparation.*') ? 'show' : '' }}"
                    id="packagesMenu">

                    <div class="submenu">

                        <a href="{{ route('aid-packages.index') }}"
                            class="{{ request()->routeIs('aid-packages.*') ? 'active' : '' }}">
                            إدارة الطرود ومكوناتها
                        </a>

                        <a href="{{ route('package-preparation.index') }}"
                            class="{{ request()->routeIs('package-preparation.index') ? 'active' : '' }}">
                            تجهيز الطرود
                        </a>

                        <a href="{{ route('package-preparation.history') }}"
                            class="{{ request()->routeIs('package-preparation.history') ? 'active' : '' }}">
                            سجل دفعات التجهيز
                        </a>

                    </div>
                </div>


                {{-- المساعدات الواردة --}}
                <button class="dropdown-toggle" type="button" data-bs-toggle="collapse"
                    data-bs-target="#incomingAidMenu"
                    aria-expanded="{{ request()->routeIs('aid-receipts.*') ? 'true' : 'false' }}">

                    <span></span>
                    المساعدات الواردة
                    <span class="float-start"></span>
                </button>

                <div class="collapse {{ request()->routeIs('aid-receipts.*') ? 'show' : '' }}" id="incomingAidMenu">

                    <div class="submenu">

                        <a href="{{ route('aid-receipts.create') }}"
                            class="{{ request()->routeIs('aid-receipts.create') ? 'active' : '' }}">
                            تسجيل استلام مساعدة
                        </a>

                        <a href="{{ route('aid-receipts.index') }}"
                            class="{{ request()->routeIs('aid-receipts.index') ? 'active' : '' }}">
                            سجل المساعدات الواردة
                        </a>

                    </div>
                </div>


                {{-- التوزيع --}}
                <a href="{{ route('distribution-cycles.index') }}"
                    class="{{ request()->routeIs('distribution-cycles.index', 'distribution-cycles.show', 'distribution-cycles.edit', 'distribution-cycles.create') ? 'active' : '' }}">
                    <span class="menu-icon"></span>
                    دورات التوزيع
                </a>


                {{-- إدارة بلاغات المواطنين - Admin و Employee --}}
                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'employee']))

                    <a href="{{ route('admin.family-data-reports.index') }}"
                        class="{{ request()->routeIs('admin.family-data-reports.*') ? 'active' : '' }}">

                        <span class="menu-icon"></span>
                        إدارة بلاغات المواطنين

                    </a>

                @endif


                {{-- إدارة المستخدمين - Admin فقط --}}
                @if(auth()->check() && auth()->user()->role === 'admin')

                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">

                        <span class="menu-icon"></span>
                        إدارة المستخدمين

                    </a>

                @endif

            </aside>


            {{-- Main Content --}}
            <main class="col-md-10 main-content">

                @yield('content')

            </main>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>