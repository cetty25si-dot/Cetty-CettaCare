<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        $user = Auth::user();

        return view('profil.index', compact('user'));
    }

    // Memperbarui foto profil
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_profil.required' => 'Silakan pilih foto profil terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = Auth::user();

        // Menghapus foto lama jika tersedia
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Menyimpan foto baru
        $path = $request->file('foto_profil')
            ->store('foto-profil', 'public');

        $user->foto_profil = $path;
        $user->save();

        return back()->with(
            'success',
            'Foto profil berhasil diperbarui!'
        );
    }

    // Menghapus foto profil
    public function hapusFoto()
    {
        $user = Auth::user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);

            $user->foto_profil = null;
            $user->save();
        }

        return back()->with(
            'success',
            'Foto profil berhasil dihapus!'
        );
    }
}
