<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan - CettaCare</title>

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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #2457a7;
            margin-bottom: 7px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #2457a7;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn:hover {
            background: #19427f;
        }

        .btn-detail {
            display: inline-block;
            padding: 7px 13px;
            background: #2457a7;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
        }

        .btn-detail:hover {
            background: #19427f;
        }

        .table-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f4f7fc;
            color: #2457a7;
        }

        td {
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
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

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #777;
        }

        .empty p {
            margin: 12px 0 18px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2457a7;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .header {
                align-items: flex-start;
            }

            .table-card {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Riwayat Pengaduan</h2>
            <p>Daftar pengaduan yang pernah kamu ajukan melalui CettaCare.</p>
        </div>

        <a href="{{ route('mahasiswa.pengaduan.create') }}" class="btn">
            + Buat Pengaduan
        </a>
    </div>

    <div class="table-card">

        @if($pengaduan->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Pengaduan</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pengaduan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>
                                <span class="status {{ strtolower($item->status) }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('mahasiswa.pengaduan.show', $item->id) }}"
                                   class="btn-detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <div class="empty">
                <h3>Belum Ada Pengaduan</h3>
                <p>Kamu belum pernah mengajukan pengaduan.</p>

                <a href="{{ route('mahasiswa.pengaduan.create') }}" class="btn">
                    Ajukan Pengaduan
                </a>
            </div>

        @endif

    </div>

    <a href="{{ route('mahasiswa.dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
