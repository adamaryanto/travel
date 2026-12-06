<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\LandingContentController;
use App\Http\Controllers\Admin\PackageCategoryController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PackageController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// Landing page publik.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/inbound', [PackageController::class, 'category'])->defaults('category', 'inbound')->name('packages.inbound');
Route::get('/outbound', [PackageController::class, 'category'])->defaults('category', 'outbound')->name('packages.outbound');
Route::get('/biz-trip', [PackageController::class, 'category'])->defaults('category', 'biztrip')->name('packages.biztrip');
Route::get('/transport', [PackageController::class, 'category'])->defaults('category', 'transport')->name('packages.transport');
Route::get('/kategori/{category}', [PackageController::class, 'category'])->name('packages.category');
Route::view('/destinations', 'destinations')->name('destinations');
Route::get('/inquiry', [InquiryController::class, 'create'])->middleware('auth')->name('inquiry.create');
Route::post('/inquiry', [InquiryController::class, 'store'])->middleware('auth')->name('inquiry.store');
Route::get('/riwayat-inquiry', [InquiryController::class, 'history'])->middleware('auth')->name('inquiry.history');

// Login admin.
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Login dengan Google (ala RentCar).
Route::get('auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// Daftar akun admin.
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');
Route::get('/verify-email', [VerificationController::class, 'show'])->name('verification.notice');
Route::post('/verify-email', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/verify-email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
Route::get('/verify-email/reset', [VerificationController::class, 'reset'])->name('verification.reset');

// Area admin (harus login sebagai admin).
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('packages', AdminPackageController::class)->except(['show']);
    Route::resource('categories', PackageCategoryController::class)->except(['show']);
    Route::post('packages/{package}/toggle', [AdminPackageController::class, 'toggle'])
        ->name('packages.toggle');
    Route::resource('inquiries', AdminInquiryController::class)->only(['index', 'show', 'update']);
    Route::post('inquiries/{inquiry}/reply', [AdminInquiryController::class, 'reply'])->name('inquiries.reply');
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('users/{user}/toggle-block', [UserController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::get('accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('accounts/create', [AccountController::class, 'create'])->name('accounts.create');
    Route::get('accounts/{user}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::post('accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::put('accounts/{user}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('accounts/{user}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    Route::get('landing-content', [LandingContentController::class, 'edit'])->name('landing-content.edit');
    Route::put('landing-content', [LandingContentController::class, 'update'])->name('landing-content.update');
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
});
