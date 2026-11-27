<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $user = User::with('role')->whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun belum terdaftar. Semua akun dibuat oleh Super Admin, silakan hubungi Admin terlebih dahulu.');
        }

        if ($user->status !== 'Aktif') {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh Super Admin. Silakan hubungi Admin untuk aktivasi kembali.');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Password salah. Periksa kembali password Anda atau gunakan fitur Lupa password.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login' => now()]);

        LogAktivitas::record(
            $user->id,
            'LOGIN',
            'auth',
            (string) $user->id,
            'Berhasil masuk ke sistem sebagai ' . ($user->role?->role_name ?? 'Pengguna'),
            $request->ip()
        );

        return redirect()->route($user->role?->dashboardRoute() ?? 'staff-crewing.dashboard');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'forgot_email' => ['required', 'email'],
            'new_password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/'],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ], [
            'new_password.min' => 'Password baru minimal harus terdiri dari 8 karakter.',
            'new_password.regex' => 'Password baru harus minimal 8 karakter dan mengandung huruf kapital, angka, serta karakter khusus.',
            'new_password_confirmation.same' => 'Konfirmasi password baru tidak sama.',
        ]);

        $email = strtolower(trim($validated['forgot_email']));
        $user = User::with('role')->whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            return back()
                ->withInput(['forgot_email' => $email])
                ->with('forgot_error', 'Akun dengan email tersebut belum terdaftar. Pastikan email sesuai akun yang dibuat Super Admin.')
                ->with('open_forgot_modal', true);
        }

        if ($user->status !== 'Aktif') {
            return back()
                ->withInput(['forgot_email' => $email])
                ->with('forgot_error', 'Akun Anda sedang dinonaktifkan oleh Super Admin sehingga tidak dapat melakukan reset password.')
                ->with('open_forgot_modal', true);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        LogAktivitas::record(
            $user->id,
            'RESET_PASSWORD',
            'auth',
            (string) $user->id,
            'Melakukan reset password mandiri (' . ($user->role?->role_name ?? 'Pengguna') . ')',
            $request->ip()
        );

        Notifikasi::sendToRole(
            'super-admin',
            'Reset Password Mandiri',
            "{$user->name} (" . ($user->role?->role_name ?? 'Pengguna') . ") telah memperbarui kata sandi akunnya secara mandiri.",
            'akun',
            '/super-admin/log-aktivitas',
            $user->id
        );

        return redirect()
            ->route('login')
            ->withInput(['email' => $user->email])
            ->with('success', 'Password berhasil diperbarui. Silakan masuk menggunakan password baru Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            LogAktivitas::record(
                $user->id,
                'LOGOUT',
                'auth',
                (string) $user->id,
                'Keluar dari sistem (' . ($user->role?->role_name ?? 'Pengguna') . ')',
                $request->ip()
            );
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
