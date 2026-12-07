@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold text-primary-pk mb-1">Dashboard Admin</h3>
            <p class="text-muted mb-0">
                Ringkasan aktivitas dan pengelolaan marketplace PasarKarya.
            </p>
        </div>

        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        {{-- TOTAL PENGGUNA --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">TOTAL PENGGUNA</span>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1">{{ number_format($totalPengguna, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Pengguna terdaftar</p>
                </div>
            </div>
        </div>

        {{-- TOTAL PRODUK --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">TOTAL PRODUK</span>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1">{{ number_format($totalProduk, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Seluruh produk terdaftar</p>
                </div>
            </div>
        </div>

        {{-- MENUNGGU --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">MENUNGGU VERIFIKASI</span>
                        <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1 text-warning">{{ number_format($produkMenunggu, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Perlu ditinjau Admin</p>
                </div>
            </div>
        </div>

        {{-- DISETUJUI --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">PRODUK DISETUJUI</span>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1 text-success">{{ number_format($produkDisetujui, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Produk lolos verifikasi</p>
                </div>
            </div>
        </div>

        {{-- DITOLAK --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">PRODUK DITOLAK</span>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1 text-danger">{{ number_format($produkDitolak, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Produk perlu diperbaiki</p>
                </div>
            </div>
        </div>

        {{-- KATEGORI --}}
        <div class="col-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold small">TOTAL KATEGORI</span>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1 text-info">{{ number_format($totalKategori, 0, ',', '.') }}</h2>
                    <p class="text-muted small mb-0">Kategori produk</p>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="row g-3 mb-4">
        {{-- GRAFIK PENGAJUAN --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Pengajuan Produk</h5>
                            <p class="text-muted small mb-0">
                                Jumlah produk yang diajukan selama {{ now()->year }}
                            </p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary">
                            {{ now()->year }}
                        </span>
                    </div>

                    <div style="height: 300px; position: relative;">
                        <canvas id="pengajuanChart"
                                data-labels="{{ json_encode($labelBulan) }}"
                                data-values="{{ json_encode($grafikPengajuan) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRAFIK STATUS --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-1">Status Produk</h5>
                        <p class="text-muted small mb-0">Distribusi status seluruh produk</p>
                    </div>

                    <div style="height: 260px; position: relative;">
                        <canvas id="statusChart"
                                data-values="{{ json_encode($grafikStatus) }}"></canvas>
                    </div>

                    <div class="mt-3 small">
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="status-dot bg-success"></span> Disetujui</span>
                            <strong>{{ $produkDisetujui }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="status-dot bg-warning"></span> Menunggu</span>
                            <strong>{{ $produkMenunggu }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="status-dot bg-danger"></span> Ditolak</span>
                            <strong>{{ $produkDitolak }}</strong>
                        </div>
                        {{-- Bagian Nonaktif DIHAPUS --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK KATEGORI --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-lg-4">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-1">Produk Berdasarkan Kategori</h5>
                        <p class="text-muted small mb-0">
                            6 kategori dengan jumlah produk terbanyak
                        </p>
                    </div>

                    <div style="height: 320px; position: relative;">
                        <canvas id="kategoriChart"
                                data-labels="{{ json_encode($labelKategori) }}"
                                data-values="{{ json_encode($dataKategori) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PENGAJUAN PRODUK TERBARU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Pengajuan Produk Terbaru</h5>
                    <p class="text-muted small mb-0">
                        Produk mahasiswa yang menunggu verifikasi
                    </p>
                </div>

                <a href="{{ route('admin.produk.index') }}" class="btn btn-pk btn-sm px-3">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if($produkTerbaru->count() > 0)

                {{-- TABEL DESKTOP --}}
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Mahasiswa</th>
                                <th>Kategori</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produkTerbaru as $produk)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            {{-- LOGIKA GAMBAR --}}
                                            @php
                                                if (Str::startsWith($produk->gambar, 'http')) {
                                                    $imgSrc = $produk->gambar;
                                                } elseif ($produk->gambar) {
                                                    $imgSrc = asset('storage/products/' . $produk->gambar);
                                                } else {
                                                    $imgSrc = null;
                                                }
                                            @endphp

                                            @if($imgSrc)
                                                <img src="{{ $imgSrc }}" alt="{{ $produk->nama_produk }}" class="product-thumb">
                                            @else
                                                <div class="product-thumb d-flex justify-content-center align-items-center bg-light text-muted">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            @endif

                                            <span class="fw-semibold">
                                                {{ $produk->nama_produk }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $produk->seller->nama ?? 'Tidak diketahui' }}
                                    </td>

                                    <td>
                                        {{ $produk->category->nama_kategori ?? 'Tidak ada kategori' }}
                                    </td>

                                    <td class="text-muted small">
                                        {{ $produk->created_at ? $produk->created_at->format('d/m/Y') : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                            <i class="bi bi-clock me-1"></i>Menunggu
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h6 class="fw-bold mt-3">Tidak ada pengajuan produk</h6>
                    <p class="text-muted small mb-0">
                        Saat ini belum ada produk yang menunggu verifikasi.
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- MENU PENGELOLAAN --}}
    <div class="row g-3">
        {{-- ANTREAN VERIFIKASI --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                <div class="card-body p-4">
                    <div class="dashboard-menu-icon bg-primary-subtle text-primary mb-3">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Antrean Verifikasi</h5>
                    <p class="text-muted small mb-3">
                        Periksa produk yang diajukan mahasiswa dan tentukan kelayakannya untuk ditampilkan di katalog.
                    </p>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-pk px-3">
                        Periksa Produk <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- KELOLA KATEGORI --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                <div class="card-body p-4">
                    <div class="dashboard-menu-icon bg-success-subtle text-success mb-3">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Kelola Kategori</h5>
                    <p class="text-muted small mb-3">
                        Tambahkan kategori baru, ubah informasi kategori, dan kelola kategori produk marketplace.
                    </p>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-success px-3">
                        Kelola Kategori <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- LOG AKTIVITAS --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                <div class="card-body p-4">
                    <div class="dashboard-menu-icon bg-primary-subtle text-primary mb-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Log Aktivitas</h5>
                    <p class="text-muted small mb-3">
                        Pantau riwayat aktivitas pengguna, perubahan data produk, dan aktivitas pengelolaan marketplace.
                    </p>
                    <a href="{{ route('admin.aktivitas.index') }}" class="btn btn-outline-primary px-3">
                        Lihat Log Aktivitas <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STYLE DASHBOARD --}}
<style>
    .stat-card { border-radius: 16px; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08) !important; }
    .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    .status-dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 7px; }
    .product-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 9px; flex-shrink: 0; }
    .dashboard-menu-card { border-radius: 16px; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .dashboard-menu-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08) !important; }
    .dashboard-menu-icon { width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    #pengajuanChart, #statusChart, #kategoriChart { max-width: 100%; }

    @media (max-width: 576px) {
        .stat-card .card-body { padding: 16px !important; }
        .stat-card h2 { font-size: 1.6rem; }
        .stat-card .small { font-size: 0.7rem !important; }
        .product-thumb { width: 40px; height: 40px; }
    }
</style>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============================
    // GRAFIK PENGAJUAN PRODUK
    // ============================
    const pengajuanCanvas = document.getElementById('pengajuanChart');

    if (pengajuanCanvas) {
        new Chart(pengajuanCanvas, {
            type: 'line',
            data: {
                labels: JSON.parse(pengajuanCanvas.dataset.labels),
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: JSON.parse(pengajuanCanvas.dataset.values),
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#4361ee'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: function(context) { return context.parsed.y + ' produk'; } } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
            }
        });
    }

    // ============================
    // GRAFIK STATUS PRODUK (Hanya 3 data)
    // ============================
    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Disetujui', 'Menunggu', 'Ditolak'],
                datasets: [{
                    data: JSON.parse(statusCanvas.dataset.values),
                    backgroundColor: [
                        '#22c55e', // Hijau
                        '#f59e0b', // Kuning
                        '#ef4444'  // Merah
                    ],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });
    }

    // ============================
    // GRAFIK PRODUK PER KATEGORI
    // ============================
    const kategoriCanvas = document.getElementById('kategoriChart');

    if (kategoriCanvas) {
        new Chart(kategoriCanvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(kategoriCanvas.dataset.labels),
                datasets: [{
                    label: 'Jumlah Produk',
                    data: JSON.parse(kategoriCanvas.dataset.values),
                    backgroundColor: '#4361ee',
                    borderRadius: 6,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: function(context) { return context.parsed.y + ' produk'; } } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
            }
        });
    }

});
</script>
@endsection