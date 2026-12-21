@extends('admin.layout')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Data Pengaduan</h4>
                <p class="text-muted mb-0">
                    Kelola laporan pengaduan mahasiswa CettaCare.
                </p>
            </div>

            <a href="{{ route('pengaduan.create') }}"
               class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>Tambah Pengaduan
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <strong>Total Pengaduan: {{ $pengaduan->count() }}</strong>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle"
                   style="background-color: white; color: #212529;">

                <thead style="background-color: #e9ecef; color: #212529;">
                    <tr>
                        <th>No.</th>
                        <th>Judul</th>
                        <th>Mahasiswa</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggapan</th>
                        <th>Deskripsi</th>
                        <th>Lampiran</th>
                        <th>Status</th>
                        <th style="min-width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengaduan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->mahasiswa?->nama ?? 'Belum dikaitkan' }}</td>
                            <td>{{ $item->kategoriData?->nama_kategori ?? $item->kategori }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->tanggapan->count() }}</td>
                            <td>{{ $item->deskripsi }}</td>

                            <td style="min-width: 130px;">
                                @forelse ($item->lampiran as $file)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $file->path_file) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-outline-primary btn-sm"
                                           title="{{ $file->nama_file }}">
                                            <i class="fa fa-paperclip me-1"></i>
                                            Lihat {{ $loop->iteration }}
                                        </a>
                                    </div>
                                @empty
                                    <span class="text-muted">Tidak ada</span>
                                @endforelse
                            </td>

                            <td>{{ $item->status }}</td>

                            <td>
                                <a href="{{ route('pengaduan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pengaduan.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                Belum ada data pengaduan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
