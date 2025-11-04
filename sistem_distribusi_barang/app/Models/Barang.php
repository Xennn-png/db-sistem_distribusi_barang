<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang'; // primary key pakai id_barang
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nama_barang','merek_barang', 'jumlah_barang', 'status'];
}
