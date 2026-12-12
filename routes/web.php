<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaPengaduanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN GUEST
// ==========================================

Route::get('/', [GuestController::class, 'index'])
    ->name('guest.index');

// Halaman Contact
Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');


// ==========================================
// LOGIN DAN REGISTRASI
// ==========================================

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


// ==========================================
// SEMUA PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('auth.logout');


    // ======================================
    // DASHBOARD DAN FITUR MAHASISWA
    // ======================================

    // Dashboard Mahasiswa
    Route::get('/mahasiswa/dashboard', function () {

        if (auth()->user()->role !== 'mahasiswa') {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        $mahasiswa = auth()->user()->mahasiswa;

        $totalPengaduan = $mahasiswa
            ? $mahasiswa->pengaduan()->count()
            : 0;

        $pengaduanDiproses = $mahasiswa
            ? $mahasiswa->pengaduan()
                ->where('status', 'Diproses')
                ->count()
            : 0;

        $pengaduanSelesai = $mahasiswa
            ? $mahasiswa->pengaduan()
                ->where('status', 'Selesai')
                ->count()
            : 0;

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'totalPengaduan',
            'pengaduanDiproses',
            'pengaduanSelesai'
        ));

    })->name('mahasiswa.dashboard');


    // Riwayat Pengaduan Mahasiswa
    Route::get('/mahasiswa/pengaduan/riwayat', [
        MahasiswaPengaduanController::class,
        'index'
    ])->name('mahasiswa.pengaduan.index');


    // Form Pengajuan Pengaduan
    Route::get('/mahasiswa/pengaduan/create', [
        MahasiswaPengaduanController::class,
        'create'
    ])->name('mahasiswa.pengaduan.create');


    // Proses Pengajuan Pengaduan
    Route::post('/mahasiswa/pengaduan', [
        MahasiswaPengaduanController::class,
        'store'
    ])->name('mahasiswa.pengaduan.store');


    // Detail Pengaduan Mahasiswa
    Route::get('/mahasiswa/pengaduan/{pengaduan}', [
        MahasiswaPengaduanController::class,
        'show'
    ])->name('mahasiswa.pengaduan.show');


    // ======================================
    // KHUSUS ADMIN
    // ======================================

    Route::middleware('admin')->group(function () {

        // Dashboard Admin
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Kategori
        Route::resource('kategori', KategoriController::class);

        // CRUD Mahasiswa
        Route::resource('mahasiswa', MahasiswaController::class);

        // CRUD Pengaduan
        Route::resource('pengaduan', PengaduanController::class)
            ->except(['show']);

        // CRUD Tanggapan
        Route::resource('tanggapan', TanggapanController::class)
            ->except(['show']);

        // CRUD User
        Route::resource('user', UserController::class);
    });

});
