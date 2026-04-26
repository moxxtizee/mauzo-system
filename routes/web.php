<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
// Authentication Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Protected Routes (Require Firebase Authentication)
Route::middleware(['firebase.auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('capital', \App\Http\Controllers\CapitalController::class);
        Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);
        Route::resource('users', UserController::class);
        Route::get('/admin/locations', [LocationController::class, 'index'])->name('admin.locations.index');
    });

    // Seller & Admin Routes
    Route::middleware('role:cashier,seller,admin')->group(function () {
        Route::resource('sales', SaleController::class)->only(['index', 'create', 'store']);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/daily', [ReportController::class, 'dailyReport'])->name('reports.daily');
        Route::get('/reports/weekly', [ReportController::class, 'weeklyReport'])->name('reports.weekly');
        Route::get('/reports/monthly', [ReportController::class, 'monthlyReport'])->name('reports.monthly');
        Route::get('/reports/yearly', [ReportController::class, 'yearly'])->name('reports.yearly');
        Route::get('/reports/pdf', [ReportController::class, 'generatePdf'])->name('reports.pdf');
        Route::get('/reports/word', [ReportController::class, 'generateWord'])->name('reports.word');
        Route::get('/reports/csv', [ReportController::class, 'generateCsv'])->name('reports.csv');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Geolocation Tracking
    Route::post('/save-location', [LocationController::class, 'store'])->name('location.store');
});
