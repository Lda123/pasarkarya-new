<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    /**
     * Menampilkan antrean produk yang menunggu verifikasi.
     */
    public function index()
    {
        $products = Product::with(['category', 'seller'])
            ->where('status_verifikasi', 'menunggu')
            ->latest()
            ->get();

        return view('admin.produk.index', compact('products'));
    }

    /**
     * Menyetujui produk.
     */
    public function approve(Product $product)
    {
        $product->update([
            'status_verifikasi' => 'disetujui',
            'catatan_admin' => null,
        ]);

        // Catat aktivitas persetujuan produk
        ActivityLogger::log(
            'Verifikasi',
            'Menyetujui Produk',
            'Admin menyetujui produk "' . $product->nama_produk . '".',
            $product->id_produk,
            $product->nama_produk
        );

        return redirect()->back()->with(
            'success',
            'Produk berhasil disetujui dan akan tampil di katalog.'
        );
    }

    /**
     * Menolak produk.
     */
    public function reject(Request $request, Product $product)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:255'
        ]);

        $product->update([
            'status_verifikasi' => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        // Catat aktivitas penolakan produk beserta alasan
        ActivityLogger::log(
            'Verifikasi',
            'Menolak Produk',
            'Admin menolak produk "' . $product->nama_produk .
            '". Alasan: ' . $request->catatan_admin,
            $product->id_produk,
            $product->nama_produk
        );

        return redirect()->back()->with(
            'success',
            'Produk ditolak dan catatan telah dikirim ke mahasiswa.'
        );
    }

    public function allProducts()
    {
        $products = \App\Models\Product::with(['seller', 'category'])->latest()->get();
        return view('admin.produk.all', compact('products'));
    }

    // TAMBAHKAN METHOD INI
    public function edit(Product $product)
    {
        $categories = \App\Models\Category::all();
        return view('admin.produk.edit', compact('product', 'categories'));
    }

    // TAMBAHKAN METHOD INI
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'id_kategori' => 'required|exists:categories,id_kategori',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $product->update($validated);

        // Catat log aktivitas admin
        if (class_exists(\App\Services\ActivityLogger::class)) {
            \App\Services\ActivityLogger::log(
                'Produk',
                'Mengedit Produk',
                'Admin mengedit data produk "' . $product->nama_produk . '".',
                $product->id_produk,
                $product->nama_produk
            );
        }

        return redirect()->route('admin.produk.all')->with('success', 'Data produk berhasil diperbarui oleh Admin.');
    }

    public function destroy(Product $product)
    {
        $namaProduk = $product->nama_produk;
        
        // 1. CEK APAKAH PRODUK SUDAH ADA DI RIWAYAT PESANAN (order_items)
        $hasOrders = \App\Models\OrderItem::where('id_produk', $product->id_produk)->exists();
        
        if ($hasOrders) {
            return redirect()->route('admin.produk.all')->with('error', 
                'Produk "' . $namaProduk . '" tidak dapat dihapus karena sudah memiliki riwayat pesanan pembeli.'
            );
        }

        // 2. Hapus file gambar dari storage jika itu file lokal (bukan link http)
        if ($product->gambar && !\Illuminate\Support\Str::startsWith($product->gambar, 'http')) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->gambar);
        }

        // 3. Hapus produk
        $product->delete();

        // 4. Catat log
        if (class_exists(\App\Services\ActivityLogger::class)) {
            \App\Services\ActivityLogger::log(
                'Produk',
                'Menghapus Produk',
                'Admin menghapus paksa produk "' . $namaProduk . '".',
                null,
                $namaProduk
            );
        }

        return redirect()->route('admin.produk.all')->with('success', 'Produk berhasil dihapus secara permanen.');
    }
}
