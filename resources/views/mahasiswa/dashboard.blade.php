
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - CettaCare</title>
</head>
<body>

    <h1>Selamat Datang di CettaCare</h1>

    <p>Halo, {{ Auth::user()->name }}!</p>
    <p>Ini adalah halaman Dashboard Mahasiswa.</p>

    <h3>Menu Mahasiswa</h3>

    <ul>
        <li>Ajukan Pengaduan</li>
        <li>Riwayat Pengaduan</li>
        <li>Profil</li>
    </ul>

    <form action="{{ route('auth.logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>

