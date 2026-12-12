<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>CettaCare - Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link href="{{ asset('admin/img/favicon.ico') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1d4ed8;
            --light: #eff6ff;
            --dark: #1e3a8a;
        }

        body {
            background-color: #f1f6ff;
        }

        .bg-primary,
        .btn-primary,
        .navbar-dark .navbar-nav .nav-link.active,
        .sidebar .navbar-nav .nav-link.active {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
        }

        .text-primary,
        a,
        .sidebar .navbar-nav .nav-link:hover {
            color: #2563eb !important;
        }

        .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        .sidebar {
            background-color: #ffffff !important;
        }

        .sidebar .navbar-nav .nav-link {
            color: #475569;
        }

        .sidebar .navbar-nav .nav-link.active {
            color: #ffffff !important;
            border-radius: 8px;
        }

        .navbar,
        .content .navbar {
            background-color: #ffffff !important;
        }

        .content {
            background-color: #f1f6ff;
        }

        .card,
        .bg-light {
            background-color: #ffffff !important;
        }

        .border-primary {
            border-color: #2563eb !important;
        }

        .progress-bar {
            background-color: #2563eb !important;
        }

        .dropdown-menu {
            border-color: #dbeafe;
        }

        .dropdown-item:hover {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .footer {
            background-color: #ffffff;
        }

        .bg-secondary {
            background-color: #ffffff !important;
            color: #334155 !important;
        }

        .table {
            color: #334155;
        }

        .table thead th {
            color: #1e3a8a;
            background-color: #eff6ff;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .stat-card {
            min-height: 115px;
            border: 1px solid #dbeafe;
        }

        .stat-card h6 {
            font-size: 24px;
            font-weight: 700;
            color: #1e3a8a;
        }

        .stat-card p {
            color: #64748b;
        }

        .chart-card {
            border: 1px solid #dbeafe;
        }

        .badge-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-diproses {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        .badge-selesai {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-lainnya {
            background-color: #e2e8f0;
            color: #475569;
        }

        .empty-data {
            color: #64748b;
            padding: 25px !important;
            text-align: center;
        }

        .admin-profile-photo {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }

        .admin-profile-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="container-fluid position-relative d-flex p-0">

    <!-- Sidebar -->
    <div class="sidebar pe-4 pb-3">
        <nav class="navbar bg-secondary navbar-dark">

            <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
                <img src="{{ asset('admin/img/logoCettaCare.png') }}"
                     alt="CettaCare"
                     style="max-width: 170px; height: auto;">
            </a>

            <div class="d-flex align-items-center ms-4 mb-4">
                <div class="position-relative">

                    @if (auth()->user()->foto_profil)
                        <img class="admin-profile-photo"
                             src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                             alt="Foto Admin">
                    @else
                        <div class="admin-profile-placeholder">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                </div>

                <div class="ms-3">
                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                    <span>Admin</span>
                </div>
            </div>

            <div class="navbar-nav w-100">

                <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link active">
                    <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                </a>

                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-laptop me-2"></i>Pengaduan
                    </a>

                    <div class="dropdown-menu bg-transparent border-0">
                        <a href="{{ route('pengaduan.index') }}" class="dropdown-item">
                            Data Pengaduan
                        </a>

                        <a href="{{ route('tanggapan.index') }}" class="dropdown-item">
                            Tanggapan
                        </a>
                    </div>
                </div>

                <a href="{{ route('kategori.index') }}" class="nav-item nav-link">
                    <i class="fa fa-th me-2"></i>Kategori
                </a>

                <a href="{{ route('mahasiswa.index') }}" class="nav-item nav-link">
                    <i class="fa fa-keyboard me-2"></i>Mahasiswa
                </a>

                <a href="{{ route('laporan.index') }}" class="nav-item nav-link">
                    <i class="fa fa-table me-2"></i>Laporan
                </a>

                <a href="{{ route('profil.index') }}" class="nav-item nav-link">
                    <i class="fa fa-user me-2"></i>Profil
                </a>

                <!-- Logout -->
                <div class="nav-item">
                    <form action="{{ route('auth.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                            <i class="fa fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>

            </div>
        </nav>
    </div>
    <!-- Sidebar End -->


    <!-- Content Start -->
    <div class="content">

        <!-- Navbar -->
        <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">

            <a href="#" class="navbar-brand d-flex d-lg-none me-4">
                <h2 class="text-primary mb-0">
                    <i class="fa fa-user-edit"></i>
                </h2>
            </a>

            <a href="#" class="sidebar-toggler flex-shrink-0">
                <i class="fa fa-bars"></i>
            </a>

            <div class="navbar-nav align-items-center ms-auto">

                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        @if (auth()->user()->foto_profil)
                            <img class="admin-profile-photo me-lg-2"
                                 src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                 alt="Foto Admin">
                        @else
                            <span class="admin-profile-placeholder me-lg-2">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif

                        <span class="d-none d-lg-inline-flex">
                            {{ auth()->user()->name }}
                        </span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">

                        <a href="{{ route('profil.index') }}" class="dropdown-item">
                            Profil
                        </a>

                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </nav>
        <!-- Navbar End -->


        <!-- Statistik -->
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">

                <div class="col-sm-6 col-xl-3">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 stat-card">
                        <i class="fa fa-clock fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Pengaduan Menunggu</p>
                            <h6 class="mb-0">{{ $pengaduanMenunggu }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 stat-card">
                        <i class="fa fa-chart-bar fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Sedang Diproses</p>
                            <h6 class="mb-0">{{ $pengaduanDiproses }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 stat-card">
                        <i class="fa fa-check-circle fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Pengaduan Selesai</p>
                            <h6 class="mb-0">{{ $pengaduanSelesai }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 stat-card">
                        <i class="fa fa-file-alt fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Total Pengaduan</p>
                            <h6 class="mb-0">{{ $totalPengaduan }}</h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Statistik End -->


        <!-- Grafik Pengaduan -->
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">

                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary text-center rounded p-4 chart-card">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Statistik Pengaduan Berdasarkan Kategori</h6>
                            <a href="{{ route('pengaduan.index') }}">Show All</a>
                        </div>

                        <canvas id="worldwide-sales"></canvas>
                    </div>
                </div>

                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary text-center rounded p-4 chart-card">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Statistik Pengaduan Berdasarkan Status</h6>
                            <a href="{{ route('laporan.index') }}">Show All</a>
                        </div>

                        <canvas id="salse-revenue"></canvas>
                    </div>
                </div>

            </div>
        </div>
        <!-- Grafik End -->


        <!-- Pengaduan Terbaru -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-secondary text-center rounded p-4">

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Pengaduan Terbaru</h6>
                    <a href="{{ route('pengaduan.index') }}">Show All</a>
                </div>

                <div class="table-responsive">
                    <table class="table text-start align-middle table-bordered table-hover mb-0">

                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul Pengaduan</th>
                                <th>Mahasiswa</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengaduanTerbaru as $item)
                                <tr>
                                    <td>
                                        {{ $item->created_at ? $item->created_at->format('d-m-Y') : '-' }}
                                    </td>

                                    <td>
                                        {{ $item->judul }}
                                    </td>

                                    <td>
                                        {{ $item->mahasiswa->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kategoriData->nama_kategori ?? $item->kategori ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'Menunggu')
                                            <span class="badge badge-menunggu">Menunggu</span>
                                        @elseif ($item->status === 'Diproses')
                                            <span class="badge badge-diproses">Diproses</span>
                                        @elseif ($item->status === 'Selesai')
                                            <span class="badge badge-selesai">Selesai</span>
                                        @else
                                            <span class="badge badge-lainnya">
                                                {{ $item->status ?? '-' }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-primary"
                                           href="{{ route('pengaduan.edit', $item->id) }}">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-data">
                                        Belum ada pengaduan yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
        <!-- Pengaduan Terbaru End -->


        <!-- Widgets -->
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">

                <div class="col-sm-12 col-md-6 col-xl-4">
                    <div class="h-100 bg-secondary rounded p-4">

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="mb-0">Informasi CettaCare</h6>
                        </div>

                        <div class="d-flex align-items-center border-bottom py-3">
                            <img class="rounded-circle flex-shrink-0"
                                 src="{{ asset('admin/img/user.jpg') }}"
                                 alt="CettaCare"
                                 style="width: 40px; height: 40px;">

                            <div class="w-100 ms-3">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-0">CettaCare</h6>
                                    <small>Admin</small>
                                </div>
                                <span>Sistem Informasi Pengaduan Mahasiswa</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center pt-3">
                            <img class="rounded-circle flex-shrink-0"
                                 src="{{ asset('admin/img/user.jpg') }}"
                                 alt="CettaCare"
                                 style="width: 40px; height: 40px;">

                            <div class="w-100 ms-3">
                                <h6 class="mb-0">CettaCare</h6>
                                <span>Kelola pengaduan mahasiswa dengan mudah.</span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-xl-4">
                    <div class="h-100 bg-secondary rounded p-4">

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Calendar</h6>
                        </div>

                        <div id="calender"></div>

                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-xl-4">
                    <div class="h-100 bg-secondary rounded p-4">

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">To Do List</h6>
                        </div>

                        <div class="d-flex mb-2">
                            <input class="form-control bg-dark border-0"
                                   type="text"
                                   placeholder="Enter task">

                            <button type="button" class="btn btn-primary ms-2">
                                Add
                            </button>
                        </div>

                        <div class="d-flex align-items-center border-bottom py-2">
                            <input class="form-check-input m-0" type="checkbox">
                            <div class="w-100 ms-3">
                                <span>Periksa pengaduan masuk</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center border-bottom py-2">
                            <input class="form-check-input m-0" type="checkbox">
                            <div class="w-100 ms-3">
                                <span>Periksa tanggapan admin</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center py-2">
                            <input class="form-check-input m-0" type="checkbox">
                            <div class="w-100 ms-3">
                                <span>Perbarui status pengaduan</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
        <!-- Widgets End -->


        <!-- Footer -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-secondary rounded-top p-4">

                <div class="row">
                    <div class="col-12 col-sm-6 text-center text-sm-start">
                        &copy; <a href="#">CettaCare</a>, All Right Reserved.
                    </div>

                    <div class="col-12 col-sm-6 text-center text-sm-end">
                        Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                        <br>
                        Distributed By:
                        <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                    </div>
                </div>

            </div>
        </div>
        <!-- Footer End -->

    </div>
    <!-- Content End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

</div>


<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('admin/lib/chart/chart.min.js') }}"></script>
<script src="{{ asset('admin/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('admin/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('admin/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('admin/lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('admin/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

<!-- Data grafik dari database -->
<script>
    window.cettaCareDashboardData = {
        kategoriLabels: @json($laporanKategori->pluck('kategori')->values()),
        kategoriData: @json($laporanKategori->pluck('jumlah')->values()),
        statusLabels: @json($laporanStatus->pluck('status')->values()),
        statusData: @json($laporanStatus->pluck('jumlah')->values())
    };
</script>

<script src="{{ asset('admin/js/main.js') }}"></script>

</body>
</html>
