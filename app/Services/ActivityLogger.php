<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Mencatat aktivitas pengguna ke database.
     */
    public static function log(
        string $kategori,
        string $aktivitas,
        ?string $deskripsi = null,
        $targetId = null,
        ?string $targetNama = null
    ): void {
        $user = Auth::user();

        ActivityLog::create([
            'id_user'       => $user?->id_user,
            'nama_pengguna' => $user?->nama,
            'role'          => $user?->role,
            'kategori'      => $kategori,
            'aktivitas'     => $aktivitas,
            'deskripsi'     => $deskripsi,
            'target_id'     => $targetId !== null ? (string) $targetId : null,
            'target_nama'   => $targetNama,
            'created_at'    => now(),
        ]);
    }
}
