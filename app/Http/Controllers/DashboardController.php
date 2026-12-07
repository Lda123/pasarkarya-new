<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        // STATISTIK UTAMA
        $totalPengguna = User::count();
        $totalProduk = Product::count();
        $produkMenunggu = Product::where('status_verifikasi', 'menunggu')->count();
        $produkDisetujui = Product::where('status_verifikasi', 'disetujui')->count();
        $produkDitolak = Product::where('status_verifikasi', 'ditolak')->count();
        $totalKategori = Category::count();

        // GRAFIK PENGAJUAN PRODUK PER BULAN
        $dataPengajuan = Product::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'bulan');

        $labelBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $grafikPengajuan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $grafikPengajuan[] = $dataPengajuan[$bulan] ?? 0;
        }

        // GRAFIK STATUS PRODUK (Hanya 3 status, nonaktif dihapus)
        $grafikStatus = [
            $produkDisetujui,
            $produkMenunggu,
            $produkDitolak,
        ];

        // GRAFIK PRODUK PER KATEGORI
        $kategoriProduk = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $labelKategori = $kategoriProduk->pluck('nama_kategori')->toArray();
        $dataKategori = $kategoriProduk->pluck('products_count')->toArray();

        // 5 PENGAJUAN PRODUK TERBARU
        $produkTerbaru = Product::with(['seller', 'category'])
            ->where('status_verifikasi', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalPengguna',
            'totalProduk',
            'produkMenunggu',
            'produkDisetujui',
            'produkDitolak',
            'totalKategori',
            'labelBulan',
            'grafikPengajuan',
            'grafikStatus',
            'labelKategori',
            'dataKategori',
            'produkTerbaru'
        ));
    }

    public function mahasiswa()
    {
        $user = Auth::user();
        $idPenjual = $user->id_user;

        // =========================
        // STATISTIK PRODUK
        // =========================
        $produkSaya = Product::where('id_penjual', $idPenjual);

        $totalProduk = (clone $produkSaya)->count();

        $produkMenunggu = (clone $produkSaya)
            ->where('status_verifikasi', 'menunggu')
            ->count();

        $produkDisetujui = (clone $produkSaya)
            ->where('status_verifikasi', 'disetujui')
            ->count();

        $produkAktif = (clone $produkSaya)
            ->where('status_verifikasi', 'disetujui')
            ->where('stok', '>', 0)
            ->count();

        // =========================
        // PESANAN
        // =========================
        $pesananAktif = Order::where('id_penjual', $idPenjual)
            ->whereNotIn('status_pesanan', ['selesai', 'ditolak', 'dibatalkan'])
            ->count();
            
        $pesananMasuk = $pesananAktif;

        $pesananSelesai = Order::where('id_penjual', $idPenjual)
            ->where('status_pesanan', 'selesai');

        // =========================
        // OMZET PENJUALAN
        // =========================
        $totalOmzet = (clone $pesananSelesai)->sum('total_harga');

        // =========================
        // TOTAL UNIT PRODUK TERJUAL
        // =========================
        $totalProdukTerjual = OrderItem::whereHas('order', function ($query) use ($idPenjual) {
                $query->where('id_penjual', $idPenjual)
                    ->where('status_pesanan', 'selesai');
            })
            ->sum('jumlah');

        // =========================
        // GRAFIK OMZET 12 BULAN
        // =========================
        $labelBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $dataOmzetBulanan = (clone $pesananSelesai)
            ->selectRaw('MONTH(tanggal_pesanan) as bulan, SUM(total_harga) as total')
            ->whereYear('tanggal_pesanan', now()->year)
            ->groupByRaw('MONTH(tanggal_pesanan)')
            ->pluck('total', 'bulan');

        $grafikOmzet = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $grafikOmzet[] = (float) ($dataOmzetBulanan[$bulan] ?? 0);
        }

        // =========================
        // GRAFIK UNIT PRODUK TERJUAL
        // =========================
        $dataProdukBulanan = OrderItem::whereHas('order', function ($query) use ($idPenjual) {
                $query->where('id_penjual', $idPenjual)
                    ->where('status_pesanan', 'selesai')
                    ->whereYear('tanggal_pesanan', now()->year);
            })
            ->selectRaw('MONTH((SELECT tanggal_pesanan FROM orders WHERE orders.id_pesanan = order_items.id_pesanan)) as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $grafikProdukTerjual = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $grafikProdukTerjual[] = (int) ($dataProdukBulanan[$bulan] ?? 0);
        }

        // =========================
        // PRODUK TERLARIS
        // =========================
        $produkTerlaris = OrderItem::whereHas('order', function ($query) use ($idPenjual) {
                $query->where('id_penjual', $idPenjual)
                    ->where('status_pesanan', 'selesai');
            })
            ->select(
                'nama_produk_snapshot',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->groupBy('nama_produk_snapshot')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // =========================
        // PESANAN TERBARU
        // =========================
        $pesananTerbaru = Order::with(['buyer', 'items'])
            ->where('id_penjual', $idPenjual)
            ->latest('tanggal_pesanan')
            ->take(5)
            ->get();

        // Hapus omzetBulanIni, omzetBulanLalu, persentaseOmzet dari compact
        return view('dashboard.mahasiswa', compact(
            'totalProduk',
            'produkMenunggu',
            'produkDisetujui',
            'produkAktif',
            'pesananAktif',
            'pesananMasuk',
            'totalOmzet',
            'totalProdukTerjual',
            'labelBulan',
            'grafikOmzet',
            'grafikProdukTerjual',
            'produkTerlaris',
            'pesananTerbaru'
        ));
    }

    public function pembeli()
    {
        $user = Auth::user();

        $pesananSaya = Order::with(['items', 'seller'])
            ->where('id_pembeli', $user->id_user)
            ->latest()
            ->get();

        return view('dashboard.pembeli', compact('pesananSaya'));
    }
}
