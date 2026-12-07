<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $budi = User::where('email', 'budi@pembeli.test')->first();
        $rina = User::where('email', 'rina@pembeli.test')->first();
        $sari = User::where('email', 'sari@mahasiswa.test')->first();
        $dito = User::where('email', 'dito@mahasiswa.test')->first();

        $produkSari = Product::where('id_penjual', $sari->id_user)->take(3)->get();
        $produkDito = Product::where('id_penjual', $dito->id_user)->take(3)->get();

        if ($produkSari->isEmpty() || $produkDito->isEmpty()) {
            return;
        }

        // 1. Pesanan Selesai 2 bulan lalu
        $order1 = Order::create([
            'kode_pesanan' => 'PK-' . date('Ymd', strtotime('-2 months')) . '-0001',
            'id_pembeli' => $budi->id_user,
            'id_penjual' => $sari->id_user,
            'tanggal_pesanan' => Carbon::now()->subMonths(2),
            'total_harga' => $produkSari[0]->harga * 2,
            'status_pesanan' => 'selesai',
            'stok_dikembalikan' => false,
        ]);
        OrderItem::create([
            'id_pesanan' => $order1->id_pesanan,
            'id_produk' => $produkSari[0]->id_produk,
            'nama_produk_snapshot' => $produkSari[0]->nama_produk,
            'harga_snapshot' => $produkSari[0]->harga,
            'jumlah' => 2,
            'subtotal' => $produkSari[0]->harga * 2,
        ]);

        // 2. Pesanan Selesai Bulan Ini
        $order2 = Order::create([
            'kode_pesanan' => 'PK-' . date('Ymd') . '-0002',
            'id_pembeli' => $rina->id_user,
            'id_penjual' => $sari->id_user,
            'tanggal_pesanan' => Carbon::now(),
            'total_harga' => $produkSari[1]->harga,
            'status_pesanan' => 'selesai',
            'stok_dikembalikan' => false,
        ]);
        OrderItem::create([
            'id_pesanan' => $order2->id_pesanan,
            'id_produk' => $produkSari[1]->id_produk,
            'nama_produk_snapshot' => $produkSari[1]->nama_produk,
            'harga_snapshot' => $produkSari[1]->harga,
            'jumlah' => 1,
            'subtotal' => $produkSari[1]->harga,
        ]);

        // 3. Pesanan Masuk Aktif (Menunggu Konfirmasi)
        $order3 = Order::create([
            'kode_pesanan' => 'PK-' . date('Ymd') . '-0003',
            'id_pembeli' => $budi->id_user,
            'id_penjual' => $sari->id_user,
            'tanggal_pesanan' => Carbon::now(),
            'total_harga' => $produkSari[2]->harga,
            'status_pesanan' => 'menunggu_konfirmasi',
            'stok_dikembalikan' => false,
            'no_hp_pembeli' => $budi->no_hp,
        ]);
        OrderItem::create([
            'id_pesanan' => $order3->id_pesanan,
            'id_produk' => $produkSari[2]->id_produk,
            'nama_produk_snapshot' => $produkSari[2]->nama_produk,
            'harga_snapshot' => $produkSari[2]->harga,
            'jumlah' => 1,
            'subtotal' => $produkSari[2]->harga,
        ]);

        // 4. Pesanan Dito: Selesai
        $order4 = Order::create([
            'kode_pesanan' => 'PK-' . date('Ymd', strtotime('-1 month')) . '-0004',
            'id_pembeli' => $rina->id_user,
            'id_penjual' => $dito->id_user,
            'tanggal_pesanan' => Carbon::now()->subMonths(1),
            'total_harga' => $produkDito[0]->harga * 3,
            'status_pesanan' => 'selesai',
            'stok_dikembalikan' => false,
        ]);
        OrderItem::create([
            'id_pesanan' => $order4->id_pesanan,
            'id_produk' => $produkDito[0]->id_produk,
            'nama_produk_snapshot' => $produkDito[0]->nama_produk,
            'harga_snapshot' => $produkDito[0]->harga,
            'jumlah' => 3,
            'subtotal' => $produkDito[0]->harga * 3,
        ]);
    }
}