<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MahasiswaOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['buyer', 'items.product'])
            ->where('id_penjual', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.pesanan.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if ((int) $order->id_penjual !== (int) Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // SAMAKAN dengan value dropdown di view
        $request->validate([
            'status_pesanan' => 'required|in:diterima,ditolak,diproses,siap_diambil',
        ]);

        // Status final tidak boleh diubah lagi
        if (in_array($order->status_pesanan, ['selesai', 'ditolak', 'dibatalkan'])) {
            return back()->with('error', 'Status pesanan ini sudah final dan tidak dapat diubah.');
        }

        // Transisi yang diizinkan (biar tidak ada lompatan aneh)
        $transisiSah = [
            'menunggu_konfirmasi' => ['diterima', 'ditolak'],
            'diterima'            => ['diproses'],
            'diproses'            => ['siap_diambil'],
        ];

        $statusBaru = $request->status_pesanan;
        $statusLama = $order->status_pesanan;

        if (!isset($transisiSah[$statusLama]) || !in_array($statusBaru, $transisiSah[$statusLama])) {
            return back()->with('error',
                "Tidak bisa mengubah status dari '{$statusLama}' ke '{$statusBaru}'."
            );
        }

        try {
            DB::beginTransaction();

            // Jika ditolak → kembalikan stok
            if ($statusBaru === 'ditolak' && !$order->stok_dikembalikan) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stok', $item->jumlah);
                    }
                }
                $order->stok_dikembalikan = true;
            }

            $order->status_pesanan = $statusBaru;
            $order->save();

            DB::commit();

            return back()->with('success', 'Status pesanan berhasil diperbarui menjadi "' . $statusBaru . '".');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}