<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\FormatController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TreatmentController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [AbsenController::class, 'home'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(Role::class.':terapis')->group(function () {
        Route::post('/absen', [AbsenController::class, 'absen'])->name('absen');
        Route::get('/treatment', [TreatmentController::class, 'index'])->name('treatments');
    });

    Route::middleware(Role::class.':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [FolderController::class, 'folders'])->name('folders');
        Route::get('/folder/{user}', [FolderController::class, 'folder'])->name('folder')->withTrashed();
        Route::post('/folder/{user}', [FormatController::class, 'store'])->name('store');
        Route::get('/format/{treatment}', [FormatController::class, 'edit'])->name('edit');
        Route::put('/format/{treatment}', [FormatController::class, 'update'])->name('update');
        Route::delete('/format/{treatment}', [FormatController::class, 'destroy'])->name('destroy');
        Route::get('/akun', [AccountController::class, 'accounts'])->name('accounts');
        Route::post('/akun', [AccountController::class, 'saveAccount'])->name('accounts.create');
        Route::put('/akun/{user}', [AccountController::class, 'saveAccount'])->name('accounts.update');
        Route::delete('/akun/{user}', [AccountController::class, 'deleteAccount'])->name('accounts.delete');
        Route::get('/absensi', [AttendanceController::class, 'attendance'])->name('attendance');
        Route::get('/penjualan', [SalesController::class, 'sales'])->name('sales');
        Route::get('/admin/folders/{user}/pdf', [FolderController::class, 'pdf'])->name('folder.pdf');
        Route::get('/pengaturan', [SettingController::class, 'settings'])->name('settings');
        Route::post('/pengaturan/kantor', [SettingController::class, 'saveOffice'])->name('office');
        Route::post('/pengaturan/password', [SettingController::class, 'password'])->name('password');
    });
});
