<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVerificationHistory extends Model
{
    protected $table = 'product_verification_histories';

    protected $primaryKey = 'id_history';

    protected $fillable = [
        'id_produk',
        'nama_produk',
        'nama_penjual',
        'status_verifikasi',
        'catatan_admin',
        'id_admin',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_produk', 'id_produk');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }
}
