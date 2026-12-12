<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\GoogleWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    // Memproses login biasa
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return $this->redirectByRole()
                ->with('success', 'Login berhasil! Selamat datang di CettaCare.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password yang kamu masukkan salah.');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.register');
    }

    // Memproses registrasi mahasiswa
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:30|unique:mahasiswa,nim',
            'email' => 'required|email|max:255|unique:users,email|unique:mahasiswa,email',
            'program_studi' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'program_studi.required' => 'Program studi wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = $validated['password'];
            $user->role = 'mahasiswa';
            $user->save();

            $user->mahasiswa()->create([
                'nim' => $validated['nim'],
                'nama' => $validated['name'],
                'email' => $validated['email'],
                'program_studi' => $validated['program_studi'],
            ]);
        });

        return redirect()->route('auth.login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan halaman lupa password
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Mengirim tautan reset password ke email
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Tautan reset password berhasil dikirim. Silakan periksa email kamu.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => $status === Password::INVALID_USER
                    ? 'Email tidak terdaftar.'
                    : 'Tautan reset password gagal dikirim. Silakan coba lagi.'
            ]);
    }

    // Menampilkan halaman reset password
    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Memproses password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('auth.login')
                ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
        }

        return back()->withErrors([
            'email' => 'Tautan reset password tidak valid atau sudah kedaluwarsa.',
        ]);
    }

    // ==========================================
    // LOGIN DENGAN GOOGLE
    // ==========================================

    // Mengarahkan pengguna ke halaman Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Memproses callback dari Google
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();

            if (!$email) {
                return redirect()->route('auth.login')
                    ->with('error', 'Email Google tidak berhasil ditemukan.');
            }

            // Mencari akun berdasarkan email yang sudah terdaftar
            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->route('auth.login')
                    ->with('error', 'Email Google belum terdaftar di CettaCare. Silakan registrasi terlebih dahulu.');
            }

            // Memastikan role akun dikenali
            if (!in_array($user->role, ['admin', 'mahasiswa'], true)) {
                return redirect()->route('auth.login')
                    ->with('error', 'Role akun tidak dikenali.');
            }

            // Login menggunakan akun yang sudah terdaftar
            Auth::login($user);

            $request->session()->regenerate();

            // Mengirim email selamat datang hanya satu kali
            if (is_null($user->google_welcome_email_sent_at)) {
                try {
                    Mail::to($user->email)->send(
                        new GoogleWelcomeMail($user->name)
                    );

                    // Menandai bahwa email selamat datang sudah dikirim
                    $user->forceFill([
                        'google_welcome_email_sent_at' => now(),
                    ])->save();

                } catch (Throwable $e) {
                    // Login tetap berhasil meskipun email gagal dikirim
                    report($e);
                }
            }

            return $this->redirectByRole()
                ->with('success', 'Login dengan Google berhasil! Selamat datang di CettaCare.');

        } catch (Throwable $e) {
            report($e);

            return redirect()->route('auth.login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }

    // ==========================================
    // PENGATURAN ROLE
    // ==========================================

    // Mengarahkan pengguna berdasarkan role
    private function redirectByRole()
    {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }

        Auth::logout();

        abort(403, 'Role akun tidak dikenali.');
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
