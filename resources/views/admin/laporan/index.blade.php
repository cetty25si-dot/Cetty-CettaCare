<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan - CettaCare</title>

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
            max-width: 1150px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            color: #123b70;
            font-size: 28px;
        }

        .header p {
            color: #777;
            margin-top: 8px;
        }

        .btn-back {
            background: #123b70;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .total-card {
            background: #123b70;
            color: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .total-card p {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .total-card h2 {
            font-size: 38px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .section h2 {
            color: #123b70;
            font-size: 20px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #edf3fa;
            color: #123b70;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .header h1 {
                font-size: 23px;
            }

            .section {
                overflow-x: auto;
                padding: 15px;
            }

            table {
                min-width: 400px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Laporan Pengaduan</h1>
            <p>Rekapitulasi data pengaduan mahasiswa CettaCare</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Total Pengaduan -->
    <div class="total-card">
        <p>Total Seluruh Pengaduan</p>
        <h2>{{ $totalPengaduan }}</h2>
    </div>

    <!-- Laporan Kategori -->
    <div class="section">
        <h2>Jumlah Pengaduan Berdasarkan Kategori</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Jumlah Pengaduan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporanKategori as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">
                            Belum ada data pengaduan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Laporan Status -->
    <div class="section">
        <h2>Jumlah Pengaduan Berdasarkan Status</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Status</th>
                    <th>Jumlah Pengaduan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporanStatus as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">
                            Belum ada data pengaduan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
