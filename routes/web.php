<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Guest
Route::get('/', [GuestController::class, 'index'])
    ->name('guest.index');

// Halaman Contact
Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');

// Login dan Registrasi
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('auth.login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('auth.login.process');

    // Registrasi Mahasiswa
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('auth.register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('auth.register.process');
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('auth.logout');

   // Dashboard Mahasiswa
Route::get('/mahasiswa/dashboard', function () {
    if (auth()->user()->role !== 'mahasiswa') {
        abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
    }

    $mahasiswa = auth()->user()->mahasiswa;

    return view('mahasiswa.dashboard', compact('mahasiswa'));
})->name('mahasiswa.dashboard');
    // Khusus Admin
    Route::middleware('admin')->group(function () {

        // Dashboard Admin
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Admin
        Route::resource('kategori', KategoriController::class);
        Route::resource('mahasiswa', MahasiswaController::class);

        Route::resource('pengaduan', PengaduanController::class)
            ->except(['show']);

        Route::resource('tanggapan', TanggapanController::class)
            ->except(['show']);

        Route::resource('user', UserController::class);
    });
});
