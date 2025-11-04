    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up(): void
        {
            Schema::create('pegawai', function (Blueprint $table) {
                // Gunakan string untuk NIP agar tidak kehilangan angka depan (contoh: 00123)
                $table->string('nip_pegawai', 20)->primary();

                $table->string('nama_pegawai', 150);
                $table->string('jabatan', 150)->nullable(); // huruf kecil untuk konsistensi
                $table->enum('role', ['admin', 'user'])->default('user');
                $table->date('tanggal_lahir')->nullable();
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
                $table->string('email', 100)->unique()->nullable();
                $table->string('password');
                $table->string('no_telepon', 20)->nullable();
                $table->text('alamat')->nullable();
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('pegawai');
        }
    };
