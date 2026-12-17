<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminController;

// Route Public
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::post('/register', [LandingController::class, 'store'])->name('register.store');
Route::get('/cek-tagihan', [LandingController::class, 'billPage'])->name('bill.page');
Route::post('/check-bill', [LandingController::class, 'checkBill'])->name('bill.check');
Route::post('/pay-bill', [LandingController::class, 'payBill'])->name('bill.pay');

// Login Admin (1 Jalur)
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Portal Admin Terproteksi
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // ACC & Tolak Pendaftaran Customer
    Route::post('/admin/registration/{id}/approve', [AdminController::class, 'approveRegistration'])->name('admin.reg.approve');
    Route::post('/admin/registration/{id}/reject', [AdminController::class, 'rejectRegistration'])->name('admin.reg.reject');

    // Verifikasi Pembayaran Tagihan
    Route::post('/admin/bill/{id}/approve', [AdminController::class, 'approveBill'])->name('admin.bill.approve');
    Route::post('/admin/bill/{id}/reject', [AdminController::class, 'rejectBill'])->name('admin.bill.reject');
});