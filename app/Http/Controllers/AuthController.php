<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* ---------- Warga: login & aktivasi (akun dibuat oleh perangkat desa) ---------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['nik' => 'required|digits:16', 'password' => 'required']);
        $user = User::where('nik', $data['nik'])->where('role', 'warga')->first();

        if (! $user || ! $user->is_active || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('nik'))->withErrors(['nik' => 'NIK atau kata sandi salah, atau akun belum diaktifkan perangkat desa.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        return redirect()->route($user->must_change_password ? 'login' : 'pelayanan');
    }

    public function activate(Request $request)
    {
        $user = $request->user();
        $data = $request->validate(['password' => 'required|min:8|confirmed']);
        $user->update(['password' => $data['password'], 'must_change_password' => false]);

        return redirect()->route('pelayanan')->with('ok', 'Akun berhasil diaktifkan. Selamat datang!');
    }

    /* ---------- Admin / Super Admin ---------- */

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $data = $request->validate(['email' => 'required', 'password' => 'required']);
        $user = User::where('email', $data['email'])->whereIn('role', ['admin', 'super_admin'])->first();

        if (! $user || ! $user->is_active || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Email/NIP atau kata sandi salah.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);   // log aktif aparatur

        if ($user->isStaff()) {
            \App\Models\Official::where('name', $user->name)->update(['last_active_at' => now()]);
        }

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $wasStaff = $request->user()?->isStaff();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasStaff ? 'admin.login' : 'home');
    }
}
