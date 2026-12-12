<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Mahasiswa - CettaCare</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f5f9;
            padding: 25px 15px;
        }

        .register-container {
            width: 100%;
            max-width: 430px;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #009CFF;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #007acc;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #ffe5e5;
            color: #b42318;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        a {
            color: #009CFF;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="register-container">

    <h2>CettaCare</h2>
    <p class="subtitle">Registrasi Akun Mahasiswa</p>

    @if ($errors->any())
        <div class="message">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('auth.register.process') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama lengkap"
            required>

        <label>NIM</label>
        <input type="text" name="nim"
            value="{{ old('nim') }}"
            placeholder="Masukkan NIM"
            required>

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email"
            required>

        <label>Program Studi</label>
        <select name="program_studi" required>
            <option value="">Pilih Program Studi</option>
            <option value="Sistem Informasi"
                {{ old('program_studi') == 'Sistem Informasi' ? 'selected' : '' }}>
                Sistem Informasi
            </option>
            <option value="Teknik Informatika"
                {{ old('program_studi') == 'Teknik Informatika' ? 'selected' : '' }}>
                Teknik Informatika
            </option>
            <option value="Teknik Listrik"
                {{ old('program_studi') == 'Teknik Listrik' ? 'selected' : '' }}>
                Teknik Listrik
            </option>
        </select>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Minimal 8 karakter"
            required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            placeholder="Ulangi password"
            required>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="{{ route('auth.login') }}">Login di sini</a>
    </div>

</div>

</body>
</html>
