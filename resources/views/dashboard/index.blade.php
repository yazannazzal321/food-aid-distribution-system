@extends('layouts.app')

@section('title', 'لوحة التحكم - Food Aid System')

@section('content')

    <div class="container-fluid">

        <!-- Page Header -->
        <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold">لوحة التحكم</h2>
                <p class="text-muted mb-0">
                    مرحباً بك، {{ auth()->user()->full_name }} 👋
                    في نظام إدارة المساعدات الغذائية
                </p>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    تسجيل الخروج
                </button>
            </form>

        </div>


        <!-- Statistics Cards -->
        <div class="row g-4">

            <!-- Families -->
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body">
                        <h6 class="text-muted">إجمالي العائلات</h6>

                        <h2 class="fw-bold text-success">
                            {{ $stats['families'] }}
                        </h2>

                        <span class="text-muted">
                            العائلات المسجلة في النظام
                        </span>
                    </div>
                </div>
            </div>


            <!-- Family Members -->
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body">
                        <h6 class="text-muted">أفراد العائلات</h6>

                        <h2 class="fw-bold text-primary">
                            {{ $stats['familyMembers'] }}
                        </h2>

                        <span class="text-muted">
                            إجمالي الأفراد المسجلين
                        </span>
                    </div>
                </div>
            </div>


            <!-- Packages -->
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body">
                        <h6 class="text-muted">الطرود الغذائية</h6>

                        <h2 class="fw-bold text-warning">
                            {{ $stats['packages'] }}
                        </h2>

                        <span class="text-muted">
                            عدد الطرود المسجلة
                        </span>
                    </div>
                </div>
            </div>


            <!-- Inventory -->
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body">
                        <h6 class="text-muted">أصناف المخزون</h6>

                        <h2 class="fw-bold text-info">
                            {{ $stats['inventoryItems'] }}
                        </h2>

                        <span class="text-muted">
                            عدد أصناف المخزون
                        </span>
                    </div>
                </div>
            </div>


            <!-- Distributions -->
            <div class="col-md-4">
                <div class="card stat-card p-3">
                    <div class="card-body">
                        <h6 class="text-muted">عمليات التوزيع</h6>

                        <h2 class="fw-bold text-danger">
                            {{ $stats['distributions'] }}
                        </h2>

                        <span class="text-muted">
                            إجمالي عمليات التوزيع
                        </span>
                    </div>
                </div>
            </div>


            <!-- Users - Admin Only -->
            @if(auth()->user()->role === 'admin')
                <div class="col-md-4">
                    <div class="card stat-card p-3">
                        <div class="card-body">
                            <h6 class="text-muted">المستخدمون</h6>

                            <h2 class="fw-bold text-secondary">
                                {{ $stats['users'] }}
                            </h2>

                            <span class="text-muted">
                                المستخدمون المسجلون
                            </span>
                        </div>
                    </div>
                </div>
            @endif

        </div>


        <!-- Welcome Section -->
        <div class="card stat-card mt-4 p-4">
            <div class="card-body">

                <h5 class="fw-bold">
                    أهلاً وسهلاً، {{ auth()->user()->full_name }}
                </h5>

                <p class="text-muted mb-0">
                    يمكنك من خلال النظام إدارة العائلات والمخزون والطرود الغذائية
                    ومتابعة عمليات توزيع المساعدات.
                </p>

            </div>
        </div>

    </div>

@endsection