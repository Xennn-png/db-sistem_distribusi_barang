<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBarang extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_barang';
    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'id_barang',
        'nip_pegawai',
        'penyetuju',
        'jumlah_barang',
        'tanggal_pengajuan',
        'alasan',
        'status_persetujuan',
        'alasan_penolakan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    protected $attributes = [
        'status_persetujuan' => 'pending',
    ];

    // Relasi ke tabel Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    // Relasi ke Pegawai yang mengajukan
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'nip_pegawai', 'nip_pegawai');
    }

    // Relasi ke admin penyetuju
    public function approver()
    {
        return $this->belongsTo(Pegawai::class, 'penyetuju', 'nip_pegawai');
    }

    public function detail()
    {
        return $this->hasMany(DetailPengajuanBarang::class, 'id_pengajuan', );
    }

}
