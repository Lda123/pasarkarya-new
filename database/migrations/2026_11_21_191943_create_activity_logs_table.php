<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id('id_log');

            // Identitas pelaku aktivitas
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('nama_pengguna', 100)->nullable();
            $table->string('role', 30)->nullable();

            // Informasi aktivitas
            $table->string('kategori', 50);
            $table->string('aktivitas', 150);
            $table->text('deskripsi')->nullable();

            // Informasi objek/data yang berkaitan
            $table->string('target_id', 100)->nullable();
            $table->string('target_nama', 255)->nullable();

            // Waktu aktivitas
            $table->timestamp('created_at')->useCurrent();

            // Index untuk pencarian dan filter
            $table->index('id_user');
            $table->index('kategori');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
