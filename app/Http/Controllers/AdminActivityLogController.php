<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    /**
     * Menampilkan daftar log aktivitas Admin.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::query();

        // Pencarian aktivitas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_pengguna', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('target_nama', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Data kategori untuk dropdown filter
        $kategoriList = ActivityLog::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Log terbaru ditampilkan di bagian atas
        $logs = $query->latest('created_at')
            ->latest('id_log')
            ->paginate(15)
            ->withQueryString();

        // Statistik
        $totalAktivitas = ActivityLog::count();
        $aktivitasHariIni = ActivityLog::whereDate('created_at', today())->count();

        return view('admin.activity_logs.index', compact(
            'logs',
            'kategoriList',
            'totalAktivitas',
            'aktivitasHariIni'
        ));
    }
}
