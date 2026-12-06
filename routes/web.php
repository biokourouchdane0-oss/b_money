<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KkiapayDepositController;
use App\Http\Controllers\WalletQrCodeController;
use App\Http\Controllers\WalletTransferController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/connexion', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/connexion', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/espace-client', [DashboardController::class, 'customer'])->name('client.home');
    Route::get('/espace-client/qr-code', WalletQrCodeController::class)->middleware('throttle:20,1')->name('client.qr');
    Route::post('/espace-client/transfert', WalletTransferController::class)->middleware('throttle:5,1')->name('client.transfer');
    Route::post('/espace-client/depot', [KkiapayDepositController::class, 'start'])->middleware('throttle:5,1')->name('client.deposit.start');
    Route::post('/espace-client/depot/{transaction}/confirmation', [KkiapayDepositController::class, 'confirm'])->middleware('throttle:10,1')->name('client.deposit.confirm');
    Route::post('/deconnexion', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::middleware('can:admin')->group(function () {
        Route::get('/administration', [DashboardController::class, 'administration'])->name('admin.home');
        Route::patch('/administration/comptes/{user}/statut', [AdminUserController::class, 'updateStatus'])->name('admin.accounts.status');
    });
});


