<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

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

        return view('mahasiswa.pengaduan.index', compact('pengaduan'));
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

        // Mengambil tanggapan admin berdasarkan pengaduan
        $pengaduan->load('tanggapan');

        return view('mahasiswa.pengaduan.show', compact('pengaduan'));
    }

    // Menampilkan form pengajuan pengaduan
    public function create(): View
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.pengaduan.create', compact('kategori'));
    }

    // Menyimpan pengajuan pengaduan
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'mahasiswa', 403);

        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return back()->with('error', 'Profil mahasiswa belum tersedia.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'lokasi' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'kategori_id.required' => 'Kategori pengaduan wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',
        ]);

        $kategori = Kategori::findOrFail($validated['kategori_id']);

        Pengaduan::create([
            'judul' => $validated['judul'],
            'kategori_id' => $kategori->id,
            'kategori' => $kategori->nama_kategori,
            'mahasiswa_id' => $mahasiswa->id,
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }
}
