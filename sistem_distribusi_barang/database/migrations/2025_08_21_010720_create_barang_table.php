    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up(): void
        {
            Schema::create('barang', function (Blueprint $table) {
                $table->id('id_barang');
                $table->string('nama_barang', 100);
                $table->string('merek_barang', 100);
                $table->integer('jumlah_barang')->nullable();
                $table->enum('status', ['Tersedia', 'Tidak Tersedia'])->default('Tersedia');
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('barang');
        }
    };
