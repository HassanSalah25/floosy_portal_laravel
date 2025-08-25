<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\InvoiceController;

// الصفحة الرئيسية
Route::get('/', function () {
    return redirect()->route('login');
});

// مسارات المصادقة
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// المسارات المحمية
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // لوحة التحكم
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // الملف الشخصي
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/change-password', [UserController::class, 'changePassword'])->name('password.change');
    
    // التحويلات
    Route::resource('transfers', TransferController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/transfers/{transfer}/cancel', [TransferController::class, 'cancel'])->name('transfers.cancel');
    Route::post('/wallet-transfer', [TransferController::class, 'walletTransfer'])->name('transfers.wallet');
    
    // الفواتير
    Route::resource('invoices', InvoiceController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::post('/invoices/{invoice}/retry', [InvoiceController::class, 'retry'])->name('invoices.retry');
});
