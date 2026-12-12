<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - CettaCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263445;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1769aa;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 28px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-desc {
            font-size: 12px;
            color: #dceeff;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 12px;
            color: #c9e4ff;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #ffffff;
            color: #1769aa;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 20px;
            right: 20px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            border: 1px solid #ffffff;
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .logout button:hover {
            background: white;
            color: #1769aa;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .user-info {
            background: white;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-photo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dceeff;
        }

        .user-placeholder {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #1769aa;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 17px;
        }

        .welcome {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 28px;
            border-left: 5px solid #1769aa;
        }

        .welcome h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #718096;
            line-height: 1.6;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 11px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        .card p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 27px;
            color: #1769aa;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 11px;
            margin-bottom: 25px;
        }

        .content-box p {
            color: #718096;
            font-size: 14px;
            line-height: 1.8;
        }

        .action-button {
            display: inline-block;
            margin-top: 17px;
            padding: 11px 18px;
            background: #1769aa;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .action-button:hover {
            background: #10558d;
            color: white;
        }

        .profile-photo-section {
            text-align: center;
            padding-bottom: 25px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .profile-photo {
            width: 115px;
            height: 115px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #dceeff;
            margin-bottom: 12px;
        }

        .profile-placeholder {
            width: 115px;
            height: 115px;
            border-radius: 50%;
            background: #1769aa;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            margin: 0 auto 12px;
        }

        .file-input {
            display: block;
            width: 100%;
            max-width: 350px;
            margin: 12px auto;
            padding: 10px;
            border: 1px solid #dce3eb;
            border-radius: 7px;
            background: #fff;
        }

        .btn-delete {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 17px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .profile-info {
            padding: 10px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .profile-info:last-child {
            border-bottom: none;
        }

        .profile-info strong {
            color: #263445;
        }

        .footer {
            text-align: center;
            color: #8995a3;
            font-size: 12px;
            margin-top: 35px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 22px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">CettaCare</div>
        <p class="brand-desc">Sistem Informasi Pengaduan Mahasiswa</p>

        <p class="menu-title">Menu Utama</p>

        <nav class="menu">
            <a href="{{ route('mahasiswa.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('mahasiswa.pengaduan.create') }}">
                Ajukan Pengaduan
            </a>

            <a href="{{ route('mahasiswa.pengaduan.index') }}">
                Riwayat Pengaduan
            </a>

            <a href="#profil">Profil Saya</a>
        </nav>

        <form action="{{ route('auth.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <div class="topbar">
            <h2>Dashboard Mahasiswa</h2>

            <div class="user-info">

                @if (Auth::user()->foto_profil)
                    <img
                        src="{{ asset('storage/' . Auth::user()->foto_profil) }}"
                        alt="Foto Profil"
                        class="user-photo">
                @else
                    <div class="user-placeholder">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif

                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Welcome -->
        <section class="welcome">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p>
                Selamat datang di CettaCare. Sampaikan pengaduanmu
                dan pantau perkembangannya dengan mudah melalui sistem ini.
            </p>
        </section>

        <!-- Ringkasan -->
        <h3 class="section-title">Ringkasan Pengaduan</h3>

        <section class="cards">
            <div class="card">
                <p>Total Pengaduan</p>
                <h2>{{ $totalPengaduan }}</h2>
            </div>

            <div class="card">
                <p>Sedang Diproses</p>
                <h2>{{ $pengaduanDiproses }}</h2>
            </div>

            <div class="card">
                <p>Pengaduan Selesai</p>
                <h2>{{ $pengaduanSelesai }}</h2>
            </div>
        </section>

        <!-- Ajukan Pengaduan -->
        <section class="content-box" id="ajukan">
            <h3 class="section-title">Ajukan Pengaduan</h3>

            <p>
                Temukan kendala atau permasalahan di lingkungan kampus?
                Sampaikan pengaduan melalui CettaCare agar dapat ditindaklanjuti.
            </p>

            <a href="{{ route('mahasiswa.pengaduan.create') }}" class="action-button">
                Buat Pengaduan
            </a>
        </section>

        <!-- Riwayat -->
        <section class="content-box" id="riwayat">
            <h3 class="section-title">Riwayat Pengaduan</h3>

            <p>
                Riwayat pengaduan yang telah kamu kirimkan akan ditampilkan
                pada bagian ini.
            </p>
        </section>

        <!-- Profil -->
        <section class="content-box" id="profil">
            <h3 class="section-title">Profil Saya</h3>

            <!-- Foto Profil -->
            <div class="profile-photo-section">

                @if (Auth::user()->foto_profil)
                    <img
                        src="{{ asset('storage/' . Auth::user()->foto_profil) }}"
                        alt="Foto Profil Mahasiswa"
                        class="profile-photo">
                @else
                    <div class="profile-placeholder">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif

                <p>Foto Profil Saya</p>

                <form action="{{ route('profil.foto.update') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <input
                        type="file"
                        name="foto_profil"
                        class="file-input"
                        accept=".jpg,.jpeg,.png,.webp"
                        required>

                    <button type="submit" class="action-button">
                        Simpan Foto Profil
                    </button>
                </form>

                @if (Auth::user()->foto_profil)
                    <form action="{{ route('profil.foto.delete') }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus foto profil?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Hapus Foto Profil
                        </button>
                    </form>
                @endif

                <p style="margin-top: 12px; font-size: 12px;">
                    Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                </p>

            </div>

            <!-- Informasi Mahasiswa -->
            @if ($mahasiswa)
                <div class="profile-info">
                    <p><strong>Nama Lengkap:</strong> {{ $mahasiswa->nama }}</p>
                </div>

                <div class="profile-info">
                    <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                </div>

                <div class="profile-info">
                    <p><strong>Email:</strong> {{ $mahasiswa->email }}</p>
                </div>

                <div class="profile-info">
                    <p><strong>Program Studi:</strong> {{ $mahasiswa->program_studi }}</p>
                </div>
            @else
                <p>Data profil mahasiswa belum tersedia.</p>
            @endif

        </section>

        <div class="footer">
            © 2026 CettaCare. Sistem Informasi Pengaduan Mahasiswa.
        </div>

    </main>

</body>

</html>
