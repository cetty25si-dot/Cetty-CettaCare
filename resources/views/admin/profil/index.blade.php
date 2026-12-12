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

        .profile-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #123b70;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin-bottom: 25px;
        }

        .profile-item {
            padding: 17px 0;
            border-bottom: 1px solid #eee;
        }

        .profile-item:last-child {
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
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Profil Admin</h1>
        <p>Informasi akun administrator CettaCare</p>
    </div>

    <div class="profile-card">

        <div class="profile-icon">
            {{ strtoupper(substr($user->name, 0, 1)) }}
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
