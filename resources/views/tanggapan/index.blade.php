@extends('admin.layout')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Data Tanggapan</h4>
                <p class="text-muted mb-0">
                    Kelola tanggapan admin untuk pengaduan mahasiswa.
                </p>
            </div>

            <a href="{{ route('tanggapan.create') }}"
               class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>Tambah Tanggapan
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
            <strong>Total Tanggapan: {{ $tanggapan->count() }}</strong>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle"
                   style="background-color: white; color: #212529; width: 100%;">

                <thead style="background-color: #e9ecef; color: #212529;">
                    <tr>
                        <th>No.</th>
                        <th>Pengaduan</th>
                        <th>Mahasiswa</th>
                        <th>Nama Admin</th>
                        <th>Isi Tanggapan</th>
                        <th style="min-width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tanggapan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul_pengaduan }}</td>
                            <td>{{ $item->nama_mahasiswa ?? 'Belum dikaitkan' }}</td>
                            <td>{{ $item->nama_admin }}</td>
                            <td>{{ $item->isi_tanggapan }}</td>

                            <td>
                                <a href="{{ route('tanggapan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('tanggapan.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus tanggapan ini?')">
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
                            <td colspan="6" class="text-center py-4">
                                Belum ada tanggapan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
