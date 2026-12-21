<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class MahasiswaPengaduanController extends Controller
{
    // Menampilkan riwayat pengaduan mahasiswa
    public function index(): View
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            $pengaduan = collect();
        } else {
            $pengaduan = $mahasiswa->pengaduan()
                ->with('kategoriData')
                ->latest()
                ->get();
        }

        return view(
            'mahasiswa.pengaduan.index',
            compact('pengaduan')
        );
    }

    // Menampilkan detail pengaduan mahasiswa
    public function show(Pengaduan $pengaduan): View
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $mahasiswa = Auth::user()->mahasiswa;

        // Memastikan pengaduan hanya dapat dilihat pemiliknya
        abort_unless(
            $mahasiswa && $pengaduan->mahasiswa_id == $mahasiswa->id,
            404
        );

        // Mengambil tanggapan admin dan lampiran
        $pengaduan->load([
            'tanggapan',
            'lampiran'
        ]);

        return view(
            'mahasiswa.pengaduan.show',
            compact('pengaduan')
        );
    }

    // Menampilkan form pengajuan pengaduan
    public function create(): View
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view(
            'mahasiswa.pengaduan.create',
            compact('kategori')
        );
    }

    // Menyimpan pengajuan pengaduan dan lampiran
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return back()->with(
                'error',
                'Profil mahasiswa belum tersedia.'
            );
        }

        // Validasi data pengaduan dan lampiran
        $validated = $request->validate([
            'judul' => [
                'required',
                'string',
                'max:150'
            ],

            'kategori_id' => [
                'required',
                'exists:kategori,id'
            ],

            'lokasi' => [
                'required',
                'string',
                'max:150'
            ],

            'deskripsi' => [
                'required',
                'string'
            ],

            'lampiran' => [
                'nullable',
                'array',
                'max:5'
            ],

            'lampiran.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',

            'kategori_id.required' => 'Kategori pengaduan wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',

            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 150 karakter.',

            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',

            'lampiran.array' => 'Format lampiran tidak valid.',
            'lampiran.max' => 'Maksimal 5 file lampiran.',

            'lampiran.*.required' => 'File lampiran wajib dipilih.',
            'lampiran.*.file' => 'Lampiran harus berupa file.',
            'lampiran.*.mimes' => 'Format lampiran harus JPG, JPEG, PNG, atau PDF.',
            'lampiran.*.max' => 'Ukuran setiap lampiran maksimal 2 MB.',
        ]);

        $kategori = Kategori::findOrFail(
            $validated['kategori_id']
        );

        $paths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $kategori,
                $mahasiswa,
                &$paths
            ) {
                // Menyimpan data pengaduan
                $pengaduan = Pengaduan::create([
                    'judul' => $validated['judul'],
                    'kategori_id' => $kategori->id,
                    'kategori' => $kategori->nama_kategori,
                    'mahasiswa_id' => $mahasiswa->id,
                    'lokasi' => $validated['lokasi'],
                    'deskripsi' => $validated['deskripsi'],
                    'status' => 'Menunggu',
                ]);

                // Menyimpan setiap file lampiran
                foreach ($request->file('lampiran', []) as $file) {
                    $path = $file->store(
                        'lampiran-pengaduan',
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'File lampiran gagal disimpan.'
                        );
                    }

                    $paths[] = $path;

                    $pengaduan->lampiran()->create([
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                        'jenis_file' => $file->getMimeType(),
                        'ukuran_file' => $file->getSize(),
                    ]);
                }
            });

        } catch (Throwable $e) {
            // Menghapus file jika penyimpanan pengaduan gagal
            if (!empty($paths)) {
                Storage::disk('public')->delete($paths);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengaduan gagal disimpan. Silakan coba lagi.'
                );
        }

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }
}
