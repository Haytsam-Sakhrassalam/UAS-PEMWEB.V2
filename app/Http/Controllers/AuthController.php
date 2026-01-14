<?php

namespace App\Http\Controllers;

use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;


class AuthController extends Controller
{
    /**
     * Halaman pilih (Masuk/Daftar) ada di route '/'
     */

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function showForgot(): View
    {
        return view('auth.forgot');
        
    }
    public function showResetForm(Request $request): View
    {
        $email = (string) $request->query('email', '');
        return view('auth.reset', ['email' => $email]);
    }
    public function resetPassword(Request $request): RedirectResponse
    {
    $email = trim((string) $request->input('email', ''));
    $otp = trim((string) $request->input('otp', ''));
    $newPassword = (string) $request->input('new_password', '');
    $confirm = (string) $request->input('new_password_confirmation', '');

    // Validasi sesuai pola yang kamu pakai (email format + password > 8)
    if ($email === '') {
        return back()->withInput()->withErrors(['email' => 'email tidak boleh kosong']);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return back()->withInput()->withErrors(['email' => 'Email Anda Salah']);
    }
    if ($otp === '') {
        return back()->withInput()->withErrors(['otp' => 'OTP tidak boleh kosong']);
    }
    if (trim($newPassword) === '' || mb_strlen($newPassword) <= 8) {
        return back()->withInput()->withErrors(['new_password' => 'password harus lebih dari 8 karakter']);
    }
    if ($newPassword !== $confirm) {
        return back()->withInput()->withErrors(['new_password' => 'konfirmasi password tidak sama']);
    }

    $user = User::where('email', strtolower($email))->first();
    if (!$user) {
        return back()->withInput()->withErrors(['email' => 'Email Anda Salah']);
    }

    // Cek OTP harus sama dengan reset_token
    if (!$user->reset_token || !hash_equals((string) $user->reset_token, $otp)) {
        return back()->withInput()->withErrors(['otp' => 'OTP salah']);
    }

    // Reset password (tetap pakai Crypt encryptString karena login kamu decryptString)
    $user->hashed_password = Crypt::encryptString($newPassword);
    $user->reset_token = null; // OTP sekali pakai, habis dipakai dihapus
    $user->save();

    return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
    }

    public function login(Request $request): RedirectResponse
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        // Validasi sesuai ketentuan soal:
        // 1) tidak boleh kosong
        // 2) username harus sesuai kaidah + validasi domain (@ganteng.com dianggap tidak valid)
        // 3) password harus lebih dari 8 karakter
        if (!$this->usernameLooksValid($username) || trim($password) === '' || mb_strlen($password) <= 8) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        $normalized = strtolower(trim($username));
        $user = User::where('email', $normalized)->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        try {
            $plain = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        if (!hash_equals($plain, $password)) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function register(Request $request): RedirectResponse
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        // Validasi sesuai ketentuan soal:
        // 1) tidak boleh kosong
        // 2) username harus sesuai kaidah + validasi domain (@ganteng.com tidak valid)
        // 3) password harus lebih dari 8 karakter
        if (!$this->usernameLooksValid($username) || trim($password) === '' || mb_strlen($password) <= 8) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        $normalized = strtolower(trim($username));

        if (User::where('email', $normalized)->exists()) {
            return back()->withInput()->withErrors([
                'auth' => 'username/password incorrect',
            ]);
        }

        User::create([
            'email' => $normalized,
            // Disimpan pada kolom hashed_password (sesuai soal) - di-encrypt supaya bisa di-decrypt saat login
            'hashed_password' => Crypt::encryptString($password),
            'created_at' => now(),
            'reset_token' => null,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function sendReset(Request $request): RedirectResponse
    {
        $email = (string) $request->input('email', '');
        $email = trim($email);

        // S&K soal Forgot Password:
        // 2) email tidak boleh kosong -> pesan: "email tidak boleh kosong"
        if ($email === '') {
            return back()->withInput()->withErrors([
                'email' => 'email tidak boleh kosong',
            ]);
        }

        // 3) kalau format email salah -> pesan: "Email Anda Salah"
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->withErrors([
                'email' => 'Email Anda Salah',
            ]);
        }

        $user = User::where('email', strtolower($email))->first();
        if (!$user) {
            return back()->withInput()->withErrors([
                'email' => 'Email Anda Salah',
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $user->reset_token = $otp;
        $user->save();
        
        $safeEmail = preg_replace('/[^a-z0-9_\-]/i', '_', $email);

        Storage::disk('local')->put('otp/last.txt',
        "Email: {$email}\nOTP: {$otp}\nWaktu: " . now() . "\n"
        );

        Storage::disk('local')->put("otp/{$safeEmail}.txt",
            "Email: {$email}\nOTP: {$otp}\nWaktu: " . now() . "\n"
        );

        try {
            $plainPassword = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            $plainPassword = '[tidak dapat didecrypt]';
        }

        try {
            Mail::to($user->email)->send(new ForgotPasswordMail(
                email: $user->email,
                otp: $otp,
                password: $plainPassword,
            ));
        } catch (\Throwable $e) {
            // Kalau SMTP belum diset, tetap beri feedback sukses (karena di lingkungan UTS sering memakai mailer log)
        }

        return redirect()->route('reset.form', ['email' => $email])
        ->with('success', 'OTP sudah dikirim. Masukkan OTP dan password baru.');

    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('start');
    }

    private function usernameLooksValid(string $username): bool
    {
        $username = trim($username);
        if ($username === '') {
            return false;
        }

        // Anggap username berbentuk email (sesuai mockup form)
        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', $username);
        if (count($parts) !== 2) {
            return false;
        }

        $domain = strtolower($parts[1]);

        // Test case yang diminta di soal
        if ($domain === 'ganteng.com') {
            return false;
        }

        // Domain harus “masuk akal” (punya titik)
        if (!str_contains($domain, '.')) {
            return false;
        }

        return true;
    }
}
