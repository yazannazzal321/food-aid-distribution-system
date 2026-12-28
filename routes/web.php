<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\AidPackageController;
use App\Http\Controllers\PackagePreparationController;
use App\Http\Controllers\AidReceiptController;
use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\DistributionCycleController;
use App\Http\Controllers\DistributionSelectionController;
use App\Http\Controllers\FamilyReviewController;
use App\Http\Controllers\DistributionSelectionReviewController;
use App\Http\Controllers\FamilyValidationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CitizenPasswordController;
use App\Http\Controllers\CitizenDashboardController;
use App\Http\Controllers\FamilyDataReportController;
use App\Http\Controllers\DistributionController;

/*
|--------------------------------------------------------------------------
| المسارات المحمية بتسجيل الدخول
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,employee'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | إدارة بلاغات أخطاء بيانات العائلة
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin/family-data-reports')
        ->name('admin.family-data-reports.')
        ->group(function () {

            Route::get('/', [\App\Http\Controllers\Admin\FamilyDataReportController::class, 'index'])
                ->name('index');

            Route::get('/{report}', [\App\Http\Controllers\Admin\FamilyDataReportController::class, 'show'])
                ->name('show');

            Route::put('/{report}', [\App\Http\Controllers\Admin\FamilyDataReportController::class, 'update'])
                ->name('update');

            Route::post('/{report}/apply-correction', [
                \App\Http\Controllers\Admin\FamilyDataReportController::class,
                'applyCorrection'
            ])->name('apply-correction');
        });

    /*
    |--------------------------------------------------------------------------
    | الصفحة الرئيسية ولوحة التحكم
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return redirect('/dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | إدارة العائلات
    |--------------------------------------------------------------------------
    */

    Route::get('/families', [FamilyController::class, 'index'])
        ->name('families.index');

    Route::get('/families/create', [FamilyController::class, 'create'])
        ->name('families.create');

    Route::post('/families', [FamilyController::class, 'store'])
        ->name('families.store');

    Route::get('/families/{id}', [FamilyController::class, 'show'])
        ->name('families.show');

    Route::get('/families/{id}/edit', [FamilyController::class, 'edit'])
        ->name('families.edit');

    Route::put('/families/{id}', [FamilyController::class, 'update'])
        ->name('families.update');

    Route::delete('/families/{id}', [FamilyController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('families.destroy');

    /*
    |--------------------------------------------------------------------------
    | إدارة أفراد العائلات
    |--------------------------------------------------------------------------
    */

    Route::get('/family-members', [FamilyMemberController::class, 'index'])
        ->name('family-members.index');

    Route::get('/family-members/create', [FamilyMemberController::class, 'create'])
        ->name('family-members.create');

    Route::post('/family-members', [FamilyMemberController::class, 'store'])
        ->name('family-members.store');

    Route::get('/family-members/{id}/edit', [FamilyMemberController::class, 'edit'])
        ->name('family-members.edit');

    Route::put('/family-members/{id}', [FamilyMemberController::class, 'update'])
        ->name('family-members.update');

    Route::delete('/family-members/{id}', [FamilyMemberController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('family-members.destroy');

    /*
    |--------------------------------------------------------------------------
    | لوحة التدقيق الذكي للعائلات - Admin فقط
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/family-validation', [FamilyValidationController::class, 'index'])
            ->name('family-validation.index');

        Route::get('/family-validation/audit-history', [FamilyValidationController::class, 'auditHistory'])
            ->name('family-validation.audit-history');

        Route::post('/family-validation/scan', [FamilyValidationController::class, 'scan'])
            ->name('family-validation.scan');

        Route::post('/family-validation/{issue}/resolve', [FamilyValidationController::class, 'resolve'])
            ->name('family-validation.resolve');
    });

    /*
    |--------------------------------------------------------------------------
    | إدارة المخزون
    |--------------------------------------------------------------------------
    */

    Route::get('/inventory-items', [InventoryItemController::class, 'index'])
        ->name('inventory-items.index');

    Route::get('/inventory-items/create', [InventoryItemController::class, 'create'])
        ->name('inventory-items.create');

    Route::post('/inventory-items', [InventoryItemController::class, 'store'])
        ->name('inventory-items.store');

    Route::get('/inventory-items/{id}/edit', [InventoryItemController::class, 'edit'])
        ->name('inventory-items.edit');

    Route::put('/inventory-items/{id}', [InventoryItemController::class, 'update'])
        ->name('inventory-items.update');

    Route::delete('/inventory-items/{id}', [InventoryItemController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('inventory-items.destroy');

    Route::get('/inventory-transactions', [InventoryTransactionController::class, 'index'])
        ->name('inventory-transactions.index');

    /*
    |--------------------------------------------------------------------------
    | إدارة الطرود الغذائية
    |--------------------------------------------------------------------------
    */

    Route::get('/aid-packages', [AidPackageController::class, 'index'])
        ->name('aid-packages.index');

    Route::get('/aid-packages/create', [AidPackageController::class, 'create'])
        ->name('aid-packages.create');

    Route::post('/aid-packages', [AidPackageController::class, 'store'])
        ->name('aid-packages.store');

    Route::get('/aid-packages/{id}', [AidPackageController::class, 'show'])
        ->name('aid-packages.show');

    Route::get('/aid-packages/{id}/edit', [AidPackageController::class, 'edit'])
        ->name('aid-packages.edit');

    Route::put('/aid-packages/{id}', [AidPackageController::class, 'update'])
        ->middleware('role:admin')
        ->name('aid-packages.update');

    Route::delete('/aid-packages/{id}', [AidPackageController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('aid-packages.destroy');

    /*
    |--------------------------------------------------------------------------
    | تجهيز الطرود الغذائية
    |--------------------------------------------------------------------------
    */

    Route::get('/package-preparation', [PackagePreparationController::class, 'index'])
        ->name('package-preparation.index');

    Route::post('/package-preparation', [PackagePreparationController::class, 'store'])
        ->name('package-preparation.store');

    Route::get('/package-preparation/history', [PackagePreparationController::class, 'history'])
        ->name('package-preparation.history');

    /*
    |--------------------------------------------------------------------------
    | استلام المساعدات
    |--------------------------------------------------------------------------
    */

    Route::get('/aid-receipts', [AidReceiptController::class, 'index'])
        ->name('aid-receipts.index');

    Route::get('/aid-receipts/create', [AidReceiptController::class, 'create'])
        ->name('aid-receipts.create');

    Route::post('/aid-receipts', [AidReceiptController::class, 'store'])
        ->name('aid-receipts.store');

    /*
    |--------------------------------------------------------------------------
    | دورات التوزيع
    |--------------------------------------------------------------------------
    */

    Route::resource('distribution-cycles', DistributionCycleController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    Route::resource('distribution-cycles', DistributionCycleController::class)
        ->only(['index', 'show']);

    /*
    |--------------------------------------------------------------------------
    | إكمال وإلغاء دورات التوزيع - Admin فقط
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        Route::post(
            '/distribution-cycles/{distributionCycle}/complete',
            [DistributionCycleController::class, 'complete']
        )->name('distribution-cycles.complete');

        Route::post(
            '/distribution-cycles/{distributionCycle}/cancel',
            [DistributionCycleController::class, 'cancel']
        )->name('distribution-cycles.cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | اختيار المستفيدين
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/distribution-cycles/{distributionCycle}/beneficiaries',
        [DistributionSelectionController::class, 'index']
    )->name('distribution-cycles.beneficiaries');

    Route::post(
        '/distribution-cycles/{distributionCycle}/beneficiaries',
        [DistributionSelectionController::class, 'store']
    )->name('distribution-cycles.beneficiaries.store');

    /*
    |--------------------------------------------------------------------------
    | مراجعة قائمة المستفيدين
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/distribution-cycles/{distributionCycle}/beneficiaries/review',
        [DistributionSelectionReviewController::class, 'show']
    )->name('distribution-cycles.beneficiaries.review');

    Route::post(
        '/distribution-cycles/{distributionCycle}/beneficiaries/submit',
        [DistributionSelectionReviewController::class, 'submit']
    )->name('distribution-cycles.beneficiaries.submit');

    Route::middleware(['role:admin'])->group(function () {

        Route::post(
            '/distribution-cycles/{distributionCycle}/beneficiaries/approve',
            [DistributionSelectionReviewController::class, 'approve']
        )->name('distribution-cycles.beneficiaries.approve');

        Route::post(
            '/distribution-cycles/{distributionCycle}/beneficiaries/revoke',
            [DistributionSelectionReviewController::class, 'revoke']
        )->name('distribution-cycles.beneficiaries.revoke');
    });

    /*
    |--------------------------------------------------------------------------
    | تدقيق بيانات عائلة ضمن دورة التوزيع
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/distribution-cycles/{distributionCycle}/beneficiaries/{item}/review',
        [FamilyReviewController::class, 'show']
    )->name('distribution-cycles.beneficiaries.family-review.show');

    Route::post(
        '/distribution-cycles/{distributionCycle}/beneficiaries/{item}/review',
        [FamilyReviewController::class, 'store']
    )->name('distribution-cycles.beneficiaries.family-review.store');

    /*
    |--------------------------------------------------------------------------
    | عمليات التوزيع واستلام الطرود
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/distribution-cycles/{distributionCycle}/distributions',
        [DistributionController::class, 'createFromApprovedSelection']
    )->name('distribution-cycles.distributions.create');

    Route::post(
        '/distributions/{distribution}/receive',
        [DistributionController::class, 'receive']
    )->name('distributions.receive');

    /*
    |--------------------------------------------------------------------------
    | إدارة المستخدمين - Admin فقط
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('users')
        ->name('users.')
        ->group(function () {

            Route::get('/', [UserController::class, 'index'])
                ->name('index');

            Route::get('/create', [UserController::class, 'create'])
                ->name('create');

            Route::post('/generate-citizen-accounts', [
                UserController::class,
                'generateCitizenAccounts'
            ])->name('generate-citizen-accounts');

            Route::post('/', [UserController::class, 'store'])
                ->name('store');

            Route::get('/{user}/edit', [UserController::class, 'edit'])
                ->name('edit');

            Route::put('/{user}', [UserController::class, 'update'])
                ->name('update');

            Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])
                ->name('toggle-status');

            Route::put('/{user}/password', [UserController::class, 'updatePassword'])
                ->name('update-password');
        });
});

/*
|--------------------------------------------------------------------------
| مسارات بوابة المواطن
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:citizen', 'password.changed'])->group(function () {

    Route::get('/citizen/dashboard', [CitizenDashboardController::class, 'index'])
        ->name('citizen.dashboard');

    Route::get('/citizen/change-password', [CitizenPasswordController::class, 'edit'])
        ->name('citizen.password.edit');

    Route::post('/citizen/change-password', [CitizenPasswordController::class, 'update'])
        ->name('citizen.password.update');

    /*
    |--------------------------------------------------------------------------
    | بلاغات أخطاء بيانات العائلة
    |--------------------------------------------------------------------------
    */

    Route::get('/citizen/reports', [FamilyDataReportController::class, 'index'])
        ->name('citizen.reports.index');

    Route::get('/citizen/reports/create', [FamilyDataReportController::class, 'create'])
        ->name('citizen.reports.create');

    Route::post('/citizen/reports', [FamilyDataReportController::class, 'store'])
        ->name('citizen.reports.store');
});
