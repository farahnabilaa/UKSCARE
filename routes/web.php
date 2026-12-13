
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\KunjunganExportController;
use App\Http\Controllers\RegisterController;

// HALAMAN UTAMA USER
Route::get('/', function () {
    return view('user.index');
})->name('home');

// LOGIN ADMIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');

// REGISTER
Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');

// HALAMAN KHUSUS ADMIN
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Siswa
    Route::resource('siswa', SiswaController::class);

    // Data Obat
    Route::resource('obat', ObatController::class);

    // Export PDF
    Route::get('/kunjungan/export/pdf',
        [KunjunganExportController::class, 'pdf'])
        ->name('kunjungan.export.pdf');

    // Export Excel
    Route::get('/kunjungan/export/excel',
        [KunjunganExportController::class, 'excel'])
        ->name('kunjungan.export.excel');

    // Data Kunjungan
    Route::resource('kunjungan', KunjunganController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
