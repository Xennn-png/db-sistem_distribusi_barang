<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengajuanBarang extends Model
{
    use HasFactory;

    protected $table = 'detail_pengajuan_barang';
    protected $fillable = [
        'id_pengajuan',
        'id_barang',
        'jumlah_barang',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanBarang::class, 'id_pengajuan');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}
