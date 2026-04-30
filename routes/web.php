<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MpesaController;
use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\JumuiaController;
use App\Http\Controllers\Admin\ExpenseCategoryController;
use App\Http\Controllers\Admin\AdvancedReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OfferingController;
use App\Http\Controllers\Admin\TitheController;
use App\Http\Controllers\Admin\OfferingReportController;
use App\Http\Controllers\Admin\MassController;
use App\Http\Controllers\Admin\JumuiaPricingController;
use App\Http\Controllers\Admin\JumuiaContributionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BackupController;

Route::get('/', function () {
    return view('welcome');
});

// ================= DASHBOARD =================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ================= PROFILE =================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================= ADMIN ROUTES =================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // ================= OFFERINGS (MANUAL - SAFE FIX) =================
    Route::get('/offerings', [OfferingController::class, 'index'])->name('offerings.index');
    Route::get('/offerings/create', [OfferingController::class, 'create'])->name('offerings.create');
    Route::post('/offerings', [OfferingController::class, 'store'])->name('offerings.store');
    Route::get('/offerings/{id}/edit', [OfferingController::class, 'edit'])->name('offerings.edit');
    Route::put('/offerings/{id}', [OfferingController::class, 'update'])->name('offerings.update');
    Route::delete('/offerings/{id}', [OfferingController::class, 'destroy'])->name('offerings.destroy');

    Route::get('/offerings/sunday', [OfferingController::class, 'sunday'])->name('offerings.sunday');
    Route::get('/offerings/export/pdf', [OfferingController::class, 'exportPdf'])->name('offerings.export.pdf');
    Route::get('/offerings/special', [OfferingController::class, 'special'])->name('offerings.special');

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/income', [WalletController::class, 'addIncome'])->name('wallet.addIncome');
    Route::post('/wallet/expense', [WalletController::class, 'addExpense'])->name('wallet.addExpense');

    // ================= OFFERING REPORTS =================
    Route::prefix('offerings/reports')->name('offerings.reports.')->group(function () {
        Route::get('/', [OfferingReportController::class, 'index'])->name('index');
        Route::get('/print', [OfferingReportController::class, 'print'])->name('print');
        Route::get('/pdf', [OfferingReportController::class, 'pdf'])->name('pdf');
    });

    // ================= BACKUP =================
    Route::get('/backup', [BackupController::class, 'export'])->name('backup.export');
    Route::get('/backup/import', [BackupController::class, 'import'])->name('backup.import');
    Route::post('/backup/import', [BackupController::class, 'importStore'])->name('backup.import.store');

    // ================= TITHE =================
    Route::get('/tithes', [TitheController::class, 'index'])->name('tithes.index');
    Route::get('/tithes/create', [TitheController::class, 'create'])->name('tithes.create');
    Route::post('/tithes', [TitheController::class, 'store'])->name('tithes.store');
    Route::get('/tithes/{id}/edit', [TitheController::class, 'edit'])->name('tithes.edit');
    Route::put('/tithes/{id}', [TitheController::class, 'update'])->name('tithes.update');
    Route::delete('/tithes/{id}', [TitheController::class, 'destroy'])->name('tithes.destroy');

    Route::get('/tithes/collection', [TitheController::class, 'collection'])->name('tithes.collection');
    Route::get('/tithes/report', [TitheController::class, 'report'])->name('tithes.report');
    Route::get('/tithes/report/pdf', [TitheController::class, 'pdf'])->name('tithes.report.pdf');
    Route::get('/tithes/pdf', [TitheController::class, 'pdf'])->name('tithes.pdf');

    // ================= EXPENSES =================
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/expenses/report/pdf', [ExpenseController::class, 'pdf'])->name('expenses.report.pdf');

    // ================= REPORTS =================
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/mass', [ReportController::class, 'massReport'])->name('reports.mass');

    // ================= FINANCE =================
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/finance/pdf', [FinanceController::class, 'pdf'])->name('finance.pdf');

    // ================= MEMBERS =================
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');

    // ================= JUMUIA =================
    Route::get('/jumuia', [JumuiaController::class, 'index'])->name('jumuia.index');
    Route::get('/jumuia/create', [JumuiaController::class, 'create'])->name('jumuia.create');
    Route::post('/jumuia', [JumuiaController::class, 'store'])->name('jumuia.store');
    Route::get('/jumuia/{id}/edit', [JumuiaController::class, 'edit'])->name('jumuia.edit');
    Route::put('/jumuia/{id}', [JumuiaController::class, 'update'])->name('jumuia.update');
    Route::delete('/jumuia/{id}', [JumuiaController::class, 'destroy'])->name('jumuia.destroy');

    // ================= CONTRIBUTIONS =================
    Route::get('/contributions', [JumuiaContributionController::class, 'index'])->name('contributions.index');
    Route::get('/contributions/create', [JumuiaContributionController::class, 'create'])->name('contributions.create');
    Route::post('/contributions', [JumuiaContributionController::class, 'store'])->name('contributions.store');
    Route::get('/contributions/{id}/edit', [JumuiaContributionController::class, 'edit'])->name('contributions.edit');
    Route::put('/contributions/{id}', [JumuiaContributionController::class, 'update'])->name('contributions.update');
    Route::delete('/contributions/{id}', [JumuiaContributionController::class, 'destroy'])->name('contributions.destroy');
    Route::get('/contributions-report', [JumuiaContributionController::class, 'report'])->name('contributions.report');
    Route::get('/contributions-pdf', [JumuiaContributionController::class, 'pdf'])->name('contributions.pdf');

    // ================= JUMUIA PRICING =================
    Route::get('/jumuia/pricing', [JumuiaPricingController::class, 'index'])->name('jumuia.pricing.index');
    Route::get('/jumuia/pricing/create', [JumuiaPricingController::class, 'create'])->name('jumuia.pricing.create');
    Route::post('/jumuia/pricing', [JumuiaPricingController::class, 'store'])->name('jumuia.pricing.store');
    Route::get('/jumuia/pricing/{id}/edit', [JumuiaPricingController::class, 'edit'])->name('jumuia.pricing.edit');
    Route::put('/jumuia/pricing/{id}', [JumuiaPricingController::class, 'update'])->name('jumuia.pricing.update');
    Route::delete('/jumuia/pricing/{id}', [JumuiaPricingController::class, 'destroy'])->name('jumuia.pricing.destroy');
    

    // ================= EXPENSE CATEGORIES =================
    Route::get('/expense-categories', [ExpenseCategoryController::class, 'index'])->name('expense-categories.index');
    Route::get('/expense-categories/create', [ExpenseCategoryController::class, 'create'])->name('expense-categories.create');
    Route::post('/expense-categories', [ExpenseCategoryController::class, 'store'])->name('expense-categories.store');
    Route::get('/expense-categories/{id}/edit', [ExpenseCategoryController::class, 'edit'])->name('expense-categories.edit');
    Route::put('/expense-categories/{id}', [ExpenseCategoryController::class, 'update'])->name('expense-categories.update');
    Route::delete('/expense-categories/{id}', [ExpenseCategoryController::class, 'destroy'])->name('expense-categories.destroy');
    Route::get('/jumuia/dashboard', [JumuiaController::class, 'dashboard'])->name('jumuia.dashboard');

    // ================= ADVANCED REPORTS =================
    Route::get('/reports/monthly', [AdvancedReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('/reports/yearly', [AdvancedReportController::class, 'yearly'])->name('reports.yearly');
    Route::get('/reports/funds', [AdvancedReportController::class, 'funds'])->name('reports.funds');
    Route::get('/reports/expenses', [AdvancedReportController::class, 'expenses'])->name('reports.expenses');

    // ================= USERS =================
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // ================= MASSES =================
    Route::get('/masses', [MassController::class, 'index'])->name('masses.index');
    Route::get('/masses/create', [MassController::class, 'create'])->name('masses.create');
    Route::post('/masses', [MassController::class, 'store'])->name('masses.store');
    Route::get('/masses/{id}/edit', [MassController::class, 'edit'])->name('masses.edit');
    Route::put('/masses/{id}', [MassController::class, 'update'])->name('masses.update');
    Route::delete('/masses/{id}', [MassController::class, 'destroy'])->name('masses.destroy');
});

Route::prefix('admin/backup')->middleware('auth')->group(function () {
    Route::get('/export', [App\Http\Controllers\Admin\BackupController::class, 'export'])->name('admin.backup.export');
    Route::get('/import', [App\Http\Controllers\Admin\BackupController::class, 'import'])->name('admin.backup.import');
    Route::post('/import', [App\Http\Controllers\Admin\BackupController::class, 'importStore'])->name('admin.backup.import.store');
});

// ================= M-PESA =================
Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush'])->name('mpesa.stkpush');
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');

require __DIR__.'/auth.php';