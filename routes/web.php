<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Owner\AnalyticsController as OwnerAnalyticsController;
use App\Http\Controllers\Owner\ReportController as OwnerReportController;
use App\Http\Controllers\Owner\StaffController as OwnerStaffController;
use App\Http\Controllers\Owner\WhatsappSettingController as OwnerWhatsappSettingController;
use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\StoreReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer Storefront (Public & Authenticated)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/ulasan', [StoreReviewController::class, 'store'])->middleware('throttle:10,1')->name('store-reviews.store');
Route::post('/ulasan/{storeReview}/bermanfaat', [StoreReviewController::class, 'helpful'])->name('store-reviews.helpful');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Cart (supports guest session & logged-in DB cart)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{itemId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{itemId}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Authentication & Staff Portal
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'staffLogin'])->name('staff.login.post');

    Route::get('/lupa-sandi', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-sandi', [ForgotPasswordController::class, 'sendVerificationEmail'])->name('password.email');
    Route::get('/reset-sandi', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-sandi', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Customer Area (Checkout, Profile, Own Order History, Reviews)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::post('/produk/{product}/ulasan', [CatalogController::class, 'storeReview'])->name('catalog.review');

    Route::prefix('akun')->name('account.')->group(function () {
        Route::get('/profil', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profil', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        Route::get('/pesanan', [AccountController::class, 'orders'])->name('orders');
        Route::get('/pesanan/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Operational Panel (Accessible strictly by Admin & Owner)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin,owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Products & Stock CRUD
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('products/{product}/stock', [AdminProductController::class, 'quickStock'])->name('products.quick-stock');

        // Categories CRUD
        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        // Banners CRUD
        Route::get('banners', [AdminBannerController::class, 'index'])->name('banners.index');
        Route::post('banners', [AdminBannerController::class, 'store'])->name('banners.store');
        Route::put('banners/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
        Route::delete('banners/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

        // Order Management (NO permanent delete route to preserve audit trail!)
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Customers (Read-only for CS/verification)
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');

        // Store Reviews Moderation
        Route::get('ulasan', [StoreReviewController::class, 'adminIndex'])->name('store-reviews.index');
        Route::delete('ulasan/{storeReview}', [StoreReviewController::class, 'destroy'])->name('store-reviews.destroy');
    });

/*
|--------------------------------------------------------------------------
| Owner Exclusive Panel (Strictly Owner Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/analytics', [OwnerAnalyticsController::class, 'index'])->name('analytics');

        // Staff & Role Management
        Route::get('/staff', [OwnerStaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [OwnerStaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{staff}', [OwnerStaffController::class, 'update'])->name('staff.update');
        Route::patch('/staff/{staff}/toggle', [OwnerStaffController::class, 'toggleActive'])->name('staff.toggle');

        // WhatsApp API Gateway & Store Settings
        Route::get('/whatsapp-settings', [OwnerWhatsappSettingController::class, 'index'])->name('whatsapp.index');
        Route::put('/whatsapp-settings', [OwnerWhatsappSettingController::class, 'update'])->name('whatsapp.update');
        Route::post('/whatsapp-settings/test', [OwnerWhatsappSettingController::class, 'testConnection'])->name('whatsapp.test');

        // Financial Reports, Export PDF/Excel, & Data Archiving
        Route::get('/reports', [OwnerReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/pdf', [OwnerReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/export/excel', [OwnerReportController::class, 'exportExcel'])->name('reports.excel');
        Route::patch('/reports/{order}/archive', [OwnerReportController::class, 'toggleArchive'])->name('reports.archive');
    });
