<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah ENUM: hapus 'siap_diantar', tambahkan 'siap_diambil'
        DB::statement("
            ALTER TABLE orders 
            MODIFY COLUMN status_pesanan ENUM(
                'menunggu_konfirmasi',
                'diterima',
                'ditolak',
                'diproses',
                'siap_diambil',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'menunggu_konfirmasi'
        ");
    }

    public function down(): void
    {
        // Rollback: kembalikan ke versi lama
        DB::statement("
            ALTER TABLE orders 
            MODIFY COLUMN status_pesanan ENUM(
                'menunggu_konfirmasi',
                'diterima',
                'ditolak',
                'diproses',
                'siap_diantar',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'menunggu_konfirmasi'
        ");
    }
};