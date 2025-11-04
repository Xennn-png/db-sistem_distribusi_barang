<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\PengajuanBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;

// Redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// ================== LOGIN & LOGOUT ==================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================== DASHBOARD UTAMA (cek role otomatis) ==================
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// ================== ADMIN AREA ==================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Persetujuan hanya untuk admin
    Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::post('/persetujuan/approve/{id}', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
    Route::post('/persetujuan/reject/{id}', [PersetujuanController::class, 'reject'])->name('persetujuan.reject');
    Route::get('/persetujuan/{id}', [PersetujuanController::class, 'show'])->name('persetujuan.show');

    // ✅ Tambahan: halaman hasil setelah approve/reject
    Route::get('/persetujuan/hasil/{status}', [PersetujuanController::class, 'hasil'])->name('persetujuan.hasil');

    // Barang (admin bisa CRUD)
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
});

// ================== USER AREA ==================
Route::middleware(['auth', 'role:user'])->group(function () {
    // Dashboard User
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/pengajuan', [PengajuanBarangController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanBarangController::class, 'store'])->name('pengajuan.store');
    Route::get('/status-pengajuan', [PengajuanBarangController::class, 'status'])->name('pengajuan.status');
    Route::get('/pengajuan/{id}/detail', [PengajuanBarangController::class, 'detail'])->name('pengajuan.detail');
    Route::get('/pengajuan/sukses', function () {
        return view('User/pengajuansukses');
    })->name('pengajuan.sukses');
});

// ================== PROFIL (bisa diakses keduanya) ==================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/profile/password', [AuthController::class, 'changePasswordForm'])->name('password.change');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('password.update');
});
