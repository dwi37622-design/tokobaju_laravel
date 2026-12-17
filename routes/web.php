<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\LoginAlertController;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    return Auth::check()
        ? redirect(Auth::user()->homePath())
        : redirect()->route('login');
});

Route::get('/home', function () {
    $products = Product::latest()->get();

    return view('home', compact('products'));
})->name('home');

// =====================================================
// HALAMAN HUKUM
// =====================================================

Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy')->name('privacy');

// =====================================================
// SESSION TIMEOUT
// =====================================================

Route::get('/session-timeout', [AuthController::class, 'timeout'])
    ->middleware(['auth', 'active.tab'])
    ->name('session.timeout');

// =====================================================
// LOGIN, REGISTER DAN OTP
// =====================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:15,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.process');

    Route::get('/otp', [AuthController::class, 'showOtp'])
        ->name('otp.show');

    Route::post('/otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:15,1')
        ->name('otp.verify');

    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])
        ->middleware('throttle:6,1')
        ->name('otp.resend');
});

// =====================================================
// KONFIRMASI AKTIVITAS LOGIN MELALUI EMAIL
// =====================================================

Route::get('/login-alert/{token}', [LoginAlertController::class, 'show'])
    ->middleware('signed')
    ->name('login-alert.show');

Route::post('/login-alert/{token}/confirm', [LoginAlertController::class, 'confirm'])
    ->middleware('throttle:10,1')
    ->name('login-alert.confirm');

Route::post('/login-alert/{token}/reject', [LoginAlertController::class, 'reject'])
    ->middleware('throttle:5,1')
    ->name('login-alert.reject');

// =====================================================
// SEMUA HALAMAN YANG MEMERLUKAN LOGIN
// =====================================================

Route::middleware('auth')->group(function () {

    // =================================================
    // PENGATURAN TAB AKTIF
    // =================================================

    // Tab baru mendaftarkan dirinya sebagai tab aktif.
    // Route ini sengaja tidak memakai middleware active.tab.

    Route::post('/tab/claim', [AuthController::class, 'claimTab'])
        ->middleware('throttle:30,1')
        ->name('tab.claim');

    // Memeriksa apakah tab masih menjadi tab aktif.
    // Route ini tidak memakai middleware idle agar polling
    // tab lama tidak memperbarui waktu aktivitas sesi.

    Route::post('/tab/status', [AuthController::class, 'tabStatus'])
        ->middleware('throttle:60,1')
        ->name('tab.status');

    // =================================================
    // HALAMAN LOGIN DAN SESSION AKTIF
    // =================================================

    Route::middleware(['active.tab', 'idle'])->group(function () {

        // LOGOUT
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // SESSION KEEPALIVE
        Route::post('/keepalive', [AuthController::class, 'keepalive'])
            ->name('keepalive');

        // =================================================
        // PENGGUNA
        // =================================================

        Route::middleware('role:pengguna')
            ->prefix('pengguna')
            ->name('pengguna.')
            ->group(function () {

                Route::get('/dashboard', [ShopController::class, 'index'])
                    ->name('dashboard');

                Route::get('/keranjang', [ShopController::class, 'cart'])
                    ->name('cart');

                Route::post('/keranjang/{product}', [ShopController::class, 'cartAdd'])
                    ->name('cart.add');

                Route::patch('/keranjang/item/{id}', [ShopController::class, 'cartUpdate'])
                    ->name('cart.update');

                Route::delete('/keranjang/item/{id}', [ShopController::class, 'cartRemove'])
                    ->name('cart.remove');

                Route::post('/checkout', [ShopController::class, 'checkout'])
                    ->name('checkout');

                Route::get('/pesanan', [ShopController::class, 'orders'])
                    ->name('orders');

                Route::get('/pesanan/{id}', [ShopController::class, 'orderShow'])
                    ->name('orders.show');
            });

        // =================================================
        // ADMIN DAN SUPER ADMIN
        // =================================================

        Route::middleware('role:admin,super_admin')
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {

                Route::get('/dashboard', [DashboardController::class, 'admin'])
                    ->middleware('role:admin')
                    ->name('dashboard');

                // PRODUK
                Route::resource('products', ProductController::class)
                    ->except(['show']);

                // PESANAN
                Route::get('/orders', [OrderController::class, 'index'])
                    ->name('orders.index');

                Route::get('/orders/{order}', [OrderController::class, 'show'])
                    ->name('orders.show');

                Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
                    ->name('orders.status');
            });

        // =================================================
        // SUPER ADMIN
        // =================================================

        Route::middleware('role:super_admin')
            ->prefix('superadmin')
            ->name('superadmin.')
            ->group(function () {

                // DASHBOARD
                Route::get('/dashboard', [DashboardController::class, 'superAdmin'])
                    ->name('dashboard');

                // MANAJEMEN PENGGUNA
                Route::get('/users', [SuperAdminController::class, 'users'])
                    ->name('users.index');

                Route::get('/users/create', [SuperAdminController::class, 'createUser'])
                    ->name('users.create');

                Route::post('/users', [SuperAdminController::class, 'storeUser'])
                    ->name('users.store');

                Route::get('/users/{user}/edit', [SuperAdminController::class, 'editUser'])
                    ->name('users.edit');

                Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])
                    ->name('users.update');

                Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])
                    ->name('users.destroy');

                // RIWAYAT LOGIN
                Route::get('/login-history', [SuperAdminController::class, 'loginHistory'])
                    ->name('login-history');

                // TRANSAKSI
                Route::get('/transaksi', [ReportController::class, 'transactions'])
                    ->name('transactions.index');

                // LAPORAN
                Route::get('/laporan', [ReportController::class, 'sales'])
                    ->name('reports.index');

                // EXPORT LAPORAN
                Route::get('/laporan/export', [ReportController::class, 'export'])
                    ->name('reports.export');
            });
    });
});
