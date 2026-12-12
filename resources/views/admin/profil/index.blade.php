<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - CettaCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #123b70;
            font-size: 28px;
        }

        .header p {
            color: #777;
            margin-top: 8px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .photo-section {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
            margin-bottom: 10px;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e5f1ff;
            margin-bottom: 12px;
        }

        .profile-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #123b70;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            margin: 0 auto 12px;
        }

        .photo-section p {
            color: #777;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .file-input {
            display: block;
            width: 100%;
            max-width: 350px;
            margin: 0 auto 12px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-save {
            background: #123b70;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            margin-left: 5px;
        }

        .profile-item {
            padding: 17px 0;
            border-bottom: 1px solid #eee;
        }

        .profile-item:last-of-type {
            border-bottom: none;
        }

        .profile-item label {
            display: block;
            color: #777;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .profile-item p {
            color: #123b70;
            font-size: 16px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .role {
            display: inline-block;
            background: #e5f1ff;
            color: #123b70;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 13px;
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            background: #123b70;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Profil Admin</h1>
        <p>Informasi akun administrator CettaCare</p>
    </div>

    <div class="profile-card">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="photo-section">

            @if ($user->foto_profil)
                <img
                    src="{{ asset('storage/' . $user->foto_profil) }}"
                    alt="Foto Profil Admin"
                    class="profile-photo"
                >
            @else
                <div class="profile-icon">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <p>Foto Profil Admin</p>

            <form action="{{ route('profil.foto.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input
                    type="file"
                    name="foto_profil"
                    class="file-input"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <button type="submit" class="btn btn-save">
                    Simpan Foto Profil
                </button>

            </form>

            @if ($user->foto_profil)
                <form action="{{ route('profil.foto.delete') }}"
                      method="POST"
                      style="margin-top: 12px;"
                      onsubmit="return confirm('Yakin ingin menghapus foto profil?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-delete">
                        Hapus Foto
                    </button>

                </form>
            @endif

            <p style="margin-top: 12px;">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

        </div>

        <div class="profile-item">
            <label>Nama Admin</label>
            <p>{{ $user->name }}</p>
        </div>

        <div class="profile-item">
            <label>Email</label>
            <p>{{ $user->email }}</p>
        </div>

        <div class="profile-item">
            <label>Role</label>
            <span class="role">{{ ucfirst($user->role) }}</span>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>
