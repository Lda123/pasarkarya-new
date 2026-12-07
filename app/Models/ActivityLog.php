<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_pengguna',
        'role',
        'kategori',
        'aktivitas',
        'deskripsi',
        'target_id',
        'target_nama',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
