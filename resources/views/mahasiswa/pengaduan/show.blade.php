<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - CettaCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fc;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h2 {
            color: #2457a7;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .detail-item {
            margin-bottom: 20px;
        }

        .detail-item label {
            display: block;
            color: #2457a7;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .detail-item p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            background: #f8faff;
            padding: 12px;
            border-radius: 7px;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .diproses {
            background: #cfe2ff;
            color: #084298;
        }

        .selesai {
            background: #d1e7dd;
            color: #0f5132;
        }

        .ditolak {
            background: #f8d7da;
            color: #842029;
        }

        .response-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .response-section h3 {
            color: #2457a7;
            margin-bottom: 18px;
            font-size: 18px;
        }

        .response-card {
            background: #f8faff;
            border-left: 4px solid #2457a7;
            padding: 18px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .response-card .admin-name {
            color: #2457a7;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .response-card .response-text {
            color: #555;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .response-date {
            color: #888;
            font-size: 12px;
            margin-top: 12px;
        }

        .no-response {
            background: #fff8e6;
            color: #856404;
            padding: 15px;
            border-radius: 7px;
            font-size: 14px;
            line-height: 1.6;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 18px;
            background: #2457a7;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .back:hover {
            background: #19427f;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h2>Detail Pengaduan</h2>
        <p class="subtitle">
            Informasi lengkap pengaduan yang telah kamu ajukan.
        </p>

        <div class="detail-item">
            <label>Judul Pengaduan</label>
            <p>{{ $pengaduan->judul }}</p>
        </div>

        <div class="detail-item">
            <label>Kategori</label>
            <p>{{ $pengaduan->kategori }}</p>
        </div>

        <div class="detail-item">
            <label>Lokasi Kejadian</label>
            <p>{{ $pengaduan->lokasi }}</p>
        </div>

        <div class="detail-item">
            <label>Deskripsi Pengaduan</label>
            <p>{{ $pengaduan->deskripsi }}</p>
        </div>

        <div class="detail-item">
            <label>Tanggal Pengajuan</label>
            <p>{{ $pengaduan->created_at->format('d-m-Y H:i') }}</p>
        </div>

        <div class="detail-item">
            <label>Status Pengaduan</label>
            <p>
                <span class="status {{ strtolower($pengaduan->status) }}">
                    {{ $pengaduan->status }}
                </span>
            </p>
        </div>

        <!-- TANGGAPAN ADMIN -->
        <div class="response-section">

            <h3>Tanggapan Admin</h3>

            @forelse($pengaduan->tanggapan as $item)

                <div class="response-card">

                    <div class="admin-name">
                        {{ $item->nama_admin }}
                    </div>

                    <div class="response-text">
                        {{ $item->isi_tanggapan }}
                    </div>

                    <div class="response-date">
                        Tanggal tanggapan:
                        {{ $item->created_at->format('d-m-Y H:i') }}
                    </div>

                </div>

            @empty

                <div class="no-response">
                    Pengaduan kamu belum mendapatkan tanggapan dari admin.
                    Silakan periksa kembali nanti.
                </div>

            @endforelse

        </div>

        <a href="{{ route('mahasiswa.pengaduan.index') }}" class="back">
            ← Kembali ke Riwayat
        </a>

    </div>

</div>

</body>
</html>
