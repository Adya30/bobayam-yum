<?php

use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\OrderRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('landing'));
Route::get('/tentang', fn() => view('tentang'));
Route::get('/produk', fn() => view('produk'));
Route::get('/testimoni', fn() => view('testimoni'));
Route::get('/our-team', fn() => view('our-team'));
Route::get('/kontak', fn() => view('kontak'));

Route::post('/pesan', [OrderRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');

// Login hanya dapat diakses langsung lewat URL /login (tidak ditautkan di navigasi publik).
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('menus', MenuController::class)->except('show');
    Route::resource('testimonials', TestimonialController::class)->except('show');
    Route::resource('orders', OrderController::class)->except('show');

    Route::get('kontak', [ContactController::class, 'index'])->name('contact.index');
    Route::get('kontak/edit', [ContactController::class, 'edit'])->name('contact.edit');
    Route::put('kontak', [ContactController::class, 'update'])->name('contact.update');

    Route::get('pembayaran', [PaymentController::class, 'edit'])->name('payment.edit');
    Route::put('pembayaran', [PaymentController::class, 'update'])->name('payment.update');
});
