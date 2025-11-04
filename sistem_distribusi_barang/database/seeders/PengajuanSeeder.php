<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PengajuanBarang;
use App\Models\DetailPengajuanBarang;
use Carbon\Carbon;

class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Buat pengajuan utama
        $pengajuan = PengajuanBarang::create([
            'nip_pegawai' => '197502201996021001',  // pegawai yang mengajukan
            'penyetuju' => '197502201996021001',    // admin penyetuju
            'tanggal_pengajuan' => Carbon::parse('2025-10-15'),
            'alasan' => 'Kebutuhan kegiatan dinas',
            'status_persetujuan'=> 'disetujui',
            'alasan_penolakan'=> 'tidak ada barang',
        ]);

        // 2️⃣ Tambahkan detail barang yang diajukan
        DetailPengajuanBarang::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'id_barang' => 1, // pastikan barang id 1 ada di tabel barang
            'jumlah_barang' => 10,
        ]);

        // 3️⃣ (Opsional) Tambah contoh barang kedua
        DetailPengajuanBarang::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'id_barang' => 2, // contoh barang kedua
            'jumlah_barang' => 5,
        ]);
    }
}
