
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_verification_histories', function (Blueprint $table) {
            $table->id('id_history');

            // Relasi ke produk, tetap nullable agar history tidak hilang
            // jika suatu saat produk dihapus
            $table->unsignedBigInteger('id_produk')->nullable();

            // Snapshot data produk saat diverifikasi
            $table->string('nama_produk', 150);
            $table->string('nama_penjual', 150)->nullable();

            // Hasil verifikasi Admin
            $table->enum('status_verifikasi', ['disetujui', 'ditolak']);

            // Catatan hanya diisi jika produk ditolak
            $table->text('catatan_admin')->nullable();

            // Admin yang melakukan verifikasi
            $table->unsignedBigInteger('id_admin')->nullable();

            $table->timestamps();

            // Relasi produk
            $table->foreign('id_produk')
                ->references('id_produk')
                ->on('products')
                ->onDelete('set null')
                ->onUpdate('cascade');

            // Relasi admin ke users
            $table->foreign('id_admin')
                ->references('id_user')
                ->on('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            // Index agar pencarian history lebih mudah
            $table->index('status_verifikasi');
            $table->index('id_produk');
            $table->index('id_admin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_verification_histories');
    }
};
