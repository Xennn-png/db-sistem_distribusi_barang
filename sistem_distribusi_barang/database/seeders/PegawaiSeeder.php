<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nip_pegawai' => 197502201996021001,
                'nama_pegawai' => 'SUWARNO, SE., MA',
                'jabatan' => 'Kepala Sub Bagian Keuangan dan Aset',
                'role' => 'admin',
                'jenis_kelamin' => 'Laki-laki',
                'email' => 'kangwarno14@gmail.com',
                'password' => Hash::make('12345'),
                'no_telepon' => '088217452687',
                'tanggal_lahir' => '1975-02-20',
                'alamat' => 'Jl. Pattimura No.1, Jombang',
            ],
            [
                'nip_pegawai' => 198005281999121001,
                'nama_pegawai' => 'ENDRO WAHYUDI, S.STP.., M.KP.',
                'jabatan' => 'Kepala Dinas Komunikasi dan Informatika',
                'role' => 'user',
                'jenis_kelamin' => 'Laki-laki',
                'email' => 'bendrox1@gmail.com',
                'password' => Hash::make('123456'),
                'no_telepon' => '081335603158',
                'tanggal_lahir' => '1975-02-20',
                'alamat' => 'Jl. Pattimura No.1, Jombang',
            ],
            [
                'nip_pegawai' => 197407271993022003,
                'nama_pegawai' => 'IDA KHUMAIDA, S.Sos.',
                'jabatan' => 'Sekretaris Dinas Komunikasi dan Informatika',
                'role' => 'user',
                'jenis_kelamin' => 'Perempuan',
                'email' => 'Idakhumaida27@gmail.com',
                'password' => Hash::make('123456'),
                'no_telepon' => '08155256274',
                'tanggal_lahir' => '1975-02-20',
                'alamat' => 'Jl. Pattimura No.1, Jombang',
            ],
            [
                'nip_pegawai' => 198404032002122001,
                'nama_pegawai' => 'ASTIKA CENDHANA WANGI, S.STP., M.Si',
                'jabatan' => 'Kepala Bidang Hubungan Masyarakat dan Komunikasi Publik',
                'role' => 'user',
                'jenis_kelamin' => 'Perempuan',
                'email' => 'acendhana@gmail.com',
                'password' => Hash::make('123456'),
                'no_telepon' => '081230042920',
                'tanggal_lahir' => '1975-02-20',
                'alamat' => 'Jl. Pattimura No.1, Jombang',
            ],
        ];

        foreach ($data as $pegawai) {
            $pegawai = array_change_key_case($pegawai, CASE_LOWER);
            Pegawai::create($pegawai);
        }
    }
}
