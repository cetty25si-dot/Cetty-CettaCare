<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaPengaduanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\UserController;
use App\Models\Pengaduan;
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
// LOGIN, REGISTRASI, DAN RESET PASSWORD
// ==========================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('auth.login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('auth.login.process');

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('auth.register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('auth.register.process');

    // Lupa Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


// ==========================================
// SEMUA PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('auth.logout');


    // ======================================
    // FITUR MAHASISWA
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

            $totalPengaduan = Pengaduan::count();

            $pengaduanMenunggu = Pengaduan::where(
                'status',
                'Menunggu'
            )->count();

            $pengaduanDiproses = Pengaduan::where(
                'status',
                'Diproses'
            )->count();

            $pengaduanSelesai = Pengaduan::where(
                'status',
                'Selesai'
            )->count();

            // Laporan berdasarkan kategori
            $laporanKategori = Pengaduan::selectRaw(
                'kategori, COUNT(*) as jumlah'
            )
                ->groupBy('kategori')
                ->get();

            // Semua status tetap ditampilkan meskipun jumlahnya 0
            $statusList = [
                'Menunggu',
                'Diproses',
                'Selesai'
            ];

            $jumlahPerStatus = Pengaduan::selectRaw(
                'status, COUNT(*) as jumlah'
            )
                ->whereIn('status', $statusList)
                ->groupBy('status')
                ->pluck('jumlah', 'status');

            $laporanStatus = collect($statusList)->map(function ($status) use ($jumlahPerStatus) {

                return (object) [
                    'status' => $status,
                    'jumlah' => (int) ($jumlahPerStatus[$status] ?? 0)
                ];

            });

            // 5 Pengaduan terbaru
            $pengaduanTerbaru = Pengaduan::with([
                'mahasiswa',
                'kategoriData'
            ])
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalPengaduan',
                'pengaduanMenunggu',
                'pengaduanDiproses',
                'pengaduanSelesai',
                'laporanKategori',
                'laporanStatus',
                'pengaduanTerbaru'
            ));

        })->name('admin.dashboard');


        // ==================================
        // HALAMAN LAPORAN
        // ==================================

        Route::get('/admin/laporan', function () {

            $totalPengaduan = Pengaduan::count();

            $laporanKategori = Pengaduan::selectRaw(
                'kategori, COUNT(*) as jumlah'
            )
                ->groupBy('kategori')
                ->get();

            $laporanStatus = Pengaduan::selectRaw(
                'status, COUNT(*) as jumlah'
            )
                ->groupBy('status')
                ->get();

            return view('admin.laporan.index', compact(
                'totalPengaduan',
                'laporanKategori',
                'laporanStatus'
            ));

        })->name('laporan.index');


        // ==================================
        // HALAMAN PROFIL ADMIN
        // ==================================

        Route::get('/admin/profil', function () {

            $user = auth()->user();

            return view('admin.profil.index', compact('user'));

        })->name('profil.index');


        // ==================================
        // CRUD KATEGORI
        // ==================================

        Route::resource('kategori', KategoriController::class);


        // ==================================
        // CRUD MAHASISWA
        // ==================================

        Route::resource('mahasiswa', MahasiswaController::class);


        // ==================================
        // CRUD PENGADUAN
        // ==================================

        Route::resource('pengaduan', PengaduanController::class)
            ->except(['show']);


        // ==================================
        // CRUD TANGGAPAN
        // ==================================

        Route::resource('tanggapan', TanggapanController::class)
            ->except(['show']);


        // ==================================
        // CRUD USER
        // ==================================

        Route::resource('user', UserController::class);

    });

});
