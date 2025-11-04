<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run()
    {
        Barang::create([
            'nama_barang' => 'Kertas HVS',
            'jumlah_barang' => '10',
            'merek_barang' => 'SIDU',
            'status' => 'Tersedia',
        ]);

        Barang::create([
            'nama_barang' => 'Bolpoint',
            'jumlah_barang' => '5',
            'merek_barang' => 'Pilot',
            'status' => 'Tersedia',
        ]);

        Barang::create([
            'nama_barang' => 'Tip-x',
            'jumlah_barang' => '5',
            'merek_barang' => 'Joyko',  
            'status' => 'Tersedia',
        ]);

        Barang::create([
            'nama_barang' => 'Tinta Printer',
            'jumlah_barang' => '5',
            'merek_barang' => 'Canon',
            'status' => 'Tersedia',
        ]);

        Barang::create([
            'nama_barang' => 'Pensil',
            'jumlah_barang' => '10',
            'merek_barang' => 'Faber-Castell',
            'status' => 'Tersedia',
        ]);

        Barang::create([
            'nama_barang' => 'Clip',
            'jumlah_barang' => '100',
            'merek_barang' => 'Joyko',
            'status' => 'Tersedia',
        ]);
    }
}
