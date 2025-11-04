<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  // Tambah ini buat factory/seeder
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;  // Buat relasi

class Pegawai extends Authenticatable
{
    use HasFactory, Notifiable;  // Tambah HasFactory

    protected $table = 'pegawai';  

    protected $primaryKey = 'nip_pegawai';
    public $incrementing = false;
    protected $keyType = 'string';  // Asumsi NIP string (misalnya '1234567890'). Kalau pure angka, ganti 'integer'

    protected $fillable = [
        'nip_pegawai',
        'nama_pegawai',  
        'jabatan',
        'role',
        'alamat', 
        'tanggal_lahir', 
        'jenis_kelamin', 
        'email', 
        'password', 
        'no_telepon'
    ];

    protected $hidden = [
        'password',
        'remember_token',  // Tambah ini biar aman saat JSON response
    ];

    // Tambah casts: auto-hash password & format date
    protected $casts = [
        'password' => 'hashed',  // Laravel auto-hash saat simpan (v10+)
        'tanggal_lahir' => 'date',
    ];

    // OVERRIDE PENTING: Auth pakai NIP sebagai identifier (kunci buat login!)
    public function getAuthIdentifierName()
    {
        return 'nip_pegawai';  // Laravel cek NIP/password saat Auth::attempt()
    }

    // Helper methods buat cek role (panggil: $pegawai->isAdmin())
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser (): bool  // Ganti spasi di nama method biar clean
    {
        return $this->role === 'user';
    }

    // Relasi: Satu pegawai bisa ajukan banyak pengajuan (sebagai pemohon)
    public function pengajuanBarang(): HasMany
    {
        return $this->hasMany(PengajuanBarang::class, 'nip_pegawai');
    }

    // Relasi: Pegawai bisa approve pengajuan (sebagai penyetuju)
    public function pengajuanDisetujui(): HasMany
    {
        return $this->hasMany(PengajuanBarang::class, 'penyetuju');
    }
}
