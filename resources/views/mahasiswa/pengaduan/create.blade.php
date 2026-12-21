<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Pengaduan - CettaCare</title>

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
            padding: 30px 20px;
        }

        .container {
            max-width: 750px;
            margin: 30px auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h2 {
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
        }

        .file-input {
            background: #f8faff;
            border: 1px dashed #2563eb;
            padding: 15px;
            cursor: pointer;
        }

        .file-info {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 8px;
        }

        .file-list {
            margin-top: 10px;
            font-size: 13px;
            color: #1e3a8a;
            overflow-wrap: anywhere;
        }

        .file-list li {
            margin-left: 20px;
            margin-bottom: 5px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #333;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Ajukan Pengaduan</h2>
        <p>Sampaikan keluhan atau permasalahan yang kamu alami di lingkungan kampus.</p>
    </div>

    <div class="form-card">

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('mahasiswa.pengaduan.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-group">
                <label for="judul">Judul Pengaduan *</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul') }}"
                    maxlength="150"
                    placeholder="Masukkan judul pengaduan"
                    required
                >
                @error('judul')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori_id">Kategori Pengaduan *</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach ($kategori as $item)
                        <option
                            value="{{ $item->id }}"
                            @selected(old('kategori_id') == $item->id)
                        >
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('kategori_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Kejadian *</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="{{ old('lokasi') }}"
                    maxlength="150"
                    placeholder="Contoh: Gedung A, Lantai 2"
                    required
                >
                @error('lokasi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Pengaduan *</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Jelaskan permasalahan yang ingin kamu sampaikan secara lengkap..."
                    required
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Upload Multiple File -->
            <div class="form-group">
                <label for="lampiran">Lampiran Bukti (Opsional)</label>

                <input
                    type="file"
                    id="lampiran"
                    name="lampiran[]"
                    class="file-input"
                    accept=".jpg,.jpeg,.png,.pdf"
                    multiple
                >

                <div class="file-info">
                    Maksimal 5 file. Format JPG, JPEG, PNG, atau PDF.
                    Ukuran maksimal 2 MB per file.
                </div>

                <ul id="file-list" class="file-list"></ul>

                <div id="file-error" class="error" role="alert"></div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Kirim Pengaduan
                </button>

                <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    const inputLampiran = document.getElementById('lampiran');
    const daftarFile = document.getElementById('file-list');
    const pesanError = document.getElementById('file-error');

    inputLampiran.addEventListener('change', function () {
        daftarFile.innerHTML = '';
        pesanError.textContent = '';
        inputLampiran.setCustomValidity('');

        const files = Array.from(inputLampiran.files);

        if (files.length > 5) {
            pesanError.textContent = 'Maksimal 5 file lampiran.';
            inputLampiran.setCustomValidity(pesanError.textContent);
            return;
        }

        for (const file of files) {
            if (file.size > 2 * 1024 * 1024) {
                pesanError.textContent =
                    'Ukuran setiap file maksimal 2 MB.';
                inputLampiran.setCustomValidity(pesanError.textContent);
                return;
            }

            if (!/\.(jpg|jpeg|png|pdf)$/i.test(file.name)) {
                pesanError.textContent =
                    'Format file harus JPG, JPEG, PNG, atau PDF.';
                inputLampiran.setCustomValidity(pesanError.textContent);
                return;
            }
        }

        files.forEach(function (file) {
            const item = document.createElement('li');
            item.textContent = file.name;
            daftarFile.appendChild(item);
        });
    });
</script>

</body>
</html>
