<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $identity = trim($request->validated('identity'));
        $password = $request->validated('password');

        // Cari user berdasarkan email atau nomor HP pasien
        $user = filter_var($identity, FILTER_VALIDATE_EMAIL)
            ? User::where('email', $identity)->first()
            : Patient::where('phone', $identity)->first()?->user;

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()
                ->withErrors(['identity' => 'Email/nomor HP atau kata sandi salah.'])
                ->onlyInput('identity');
        }

        if (! $user->is_active) {
            return back()
                ->withErrors(['identity' => 'Akun Anda sedang dinonaktifkan. Hubungi admin klinik.'])
                ->onlyInput('identity');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // otomatis di-hash oleh cast 'password' => 'hashed' di User.php
                'role' => 'pasien',
                'is_active' => true,
            ]);

            Patient::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'name' => $data['name'],
                'birth_date' => $data['dob'],
                'phone' => $data['phone'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di Klinik Online.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'dokter' => redirect()->intended(route('dokter.dashboard')),
            default => redirect()->intended(route('pasien.dashboard')),
        };
    }
}
