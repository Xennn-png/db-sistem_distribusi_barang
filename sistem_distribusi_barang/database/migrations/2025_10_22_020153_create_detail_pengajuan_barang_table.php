<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_pengajuan_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengajuan')
                ->constrained('pengajuan_barang', 'id_pengajuan')
                ->onDelete('cascade');
            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->onDelete('cascade');
            $table->integer('jumlah_barang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengajuan_barang');
    }
};
