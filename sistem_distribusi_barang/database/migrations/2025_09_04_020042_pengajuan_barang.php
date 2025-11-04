<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_barang', function (Blueprint $table) {
            $table->id('id_pengajuan');

            // Relasi ke pegawai (nip_pegawai string)
            $table->string('nip_pegawai', 20); // pegawai yang mengajukan
            $table->string('penyetuju', 20)->nullable(); // admin penyetuju

            $table->date('tanggal_pengajuan');
            $table->text('alasan')->nullable();

            $table->enum('status_persetujuan', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('alasan_penolakan')->nullable();

            $table->timestamps();

            // === Foreign Keys ===
            $table->foreign('nip_pegawai')
                ->references('nip_pegawai')->on('pegawai')
                ->onDelete('cascade');

            $table->foreign('penyetuju')
                ->references('nip_pegawai')->on('pegawai')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_barang');
    }
};
