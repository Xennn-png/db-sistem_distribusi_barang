<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function showLoginForm()
    {
        return view('auth.login'); // Pastikan view login ada di resources/views/auth/login.blade.php
    }

    /**
     * Proses login pengguna
     */
    public function login(Request $request)
    {
        $request->validate([
            'nip_pegawai' => 'required|numeric',
            'password' => 'required',
        ]);

        $credentials = $request->only('nip_pegawai', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $pegawai = Auth::user();

            // Arahkan berdasarkan role
            if ($pegawai->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($pegawai->role === 'user') {
                return redirect()->route('user.dashboard');
            } else {
                Auth::logout();
                return back()->with('error', 'Role tidak dikenali.');
            }
        }

        return back()->withErrors([
            'nip_pegawai' => 'NIP atau sandi salah.',
        ]);
    }

    /**
     * Logout dan hapus sesi
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }

    /**
     * Menampilkan dashboard sesuai role user
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return app(\App\Http\Controllers\AdminDashboardController::class)->index();
        } 

        if ($user->role === 'user') {
            return app(\App\Http\Controllers\UserDashboardController::class)->index();
        }

        return redirect()->route('login.form')->with('error', 'Role tidak dikenali.');
    }

    /**
     * 🔹 Menampilkan halaman profil pengguna
     */
    public function profile()
    {
        $user = Auth::user();

        // Ambil data pegawai yang sesuai user login
        $pegawai = Pegawai::where('nip_pegawai', $user->nip_pegawai)->first();

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('profile', compact('pegawai'));
    }
    public function changePasswordForm()
    {
        return view('User.gantisandi');
    }
   public function updatePassword(Request $request)
    {
    $request->validate([
        'new_password' => 'required|min:6|confirmed',
    ]);

    $user = Auth::user(); // otomatis ambil user login (admin / pegawai)

    // 🔄 Update password baru langsung (tanpa cek password lama)
    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect()->route('profile')->with('success', 'Password berhasil diubah.');
    
    }

}
