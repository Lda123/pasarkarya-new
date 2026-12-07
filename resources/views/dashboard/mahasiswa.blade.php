@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container py-5">
    
    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold text-primary-pk mb-1">Dashboard Penjual</h3>
            <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->nama }}. Berikut ringkasan performa toko Anda.</p>
        </div>
        <a href="{{ route('mahasiswa.produk.create') }}" class="btn btn-accent px-4 py-2">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
        </a>
    </div>

    {{-- STATISTIK CARD --}}
    <div class="row g-3 mb-4">
        
        {{-- Card Total Omzet --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-white-50 mb-0 fw-bold small text-uppercase">Total Omzet</p>
                        <i class="bi bi-wallet2 fs-4 text-white-50"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
                    
                    <small class="text-white-50">
                        <i class="bi bi-info-circle me-1"></i> Total dari pesanan selesai
                    </small>
                </div>
            </div>
        </div>

        {{-- Card Produk Terjual --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted mb-0 fw-bold small text-uppercase">Produk Terjual</p>
                        <i class="bi bi-box-seam fs-4 text-success"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1">{{ $totalProdukTerjual }} <span class="fs-6 text-muted fw-normal">unit</span></h3>
                    <small class="text-muted">Dari pesanan selesai</small>
                </div>
            </div>
        </div>

        {{-- Card Total Produk --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted mb-0 fw-bold small text-uppercase">Total Produk</p>
                        <i class="bi bi-collection fs-4 text-primary-pk"></i>
                    </div>
                    <h3 class="fw-bold text-primary-pk mb-1">{{ $totalProduk }}</h3>
                    <small class="text-muted">{{ $produkDisetujui }} Disetujui | {{ $produkMenunggu }} Menunggu</small>
                </div>
            </div>
        </div>

        {{-- Card Pesanan Aktif --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm bg-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted mb-0 fw-bold small text-uppercase">Pesanan Aktif</p>
                        <i class="bi bi-cart-check fs-4 text-warning"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-1">{{ $pesananAktif }}</h3>
                    <small class="text-muted">Perlu diproses/diambil</small>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK & MENU AKSES CEPAT --}}
    <div class="row g-4 mb-4">
        {{-- Grafik Omzet --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Grafik Omzet {{ date('Y') }}</h5>
                        <span class="badge bg-light text-dark border">Hanya pesanan selesai</span>
                    </div>
                    <div style="height: 300px; position: relative;">
                        {{-- PERBAIKAN: Data dipindah ke data-attribute agar VS Code tidak error --}}
                        <canvas id="omzetChart" 
                                data-labels="{{ json_encode($labelBulan) }}" 
                                data-values="{{ json_encode($grafikOmzet) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 bg-light">
                <div class="card-body p-4 d-flex flex-column justify-content-center">
                    <h5 class="fw-bold mb-4 text-center">Akses Cepat</h5>
                    
                    <a href="{{ route('mahasiswa.pesanan.index') }}" class="btn btn-outline-primary btn-lg w-100 mb-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-cart-check me-2"></i> Pesanan Masuk</span>
                        @if($pesananMasuk > 0)
                            <span class="badge bg-danger rounded-pill">{{ $pesananMasuk }}</span>
                        @endif
                    </a>

                    <a href="{{ route('mahasiswa.produk.index') }}" class="btn btn-outline-secondary btn-lg w-100 mb-3 text-start">
                        <i class="bi bi-box-seam me-2"></i> Kelola Produk Saya
                    </a>
                    
                    <a href="{{ route('mahasiswa.produk.create') }}" class="btn btn-accent btn-lg w-100 text-start">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL PRODUK TERLARIS & PESANAN TERBARU --}}
    <div class="row g-4">
        
        {{-- Produk Terlaris --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">5 Produk Terlaris</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th class="text-center">Terjual</th>
                                    <th class="text-end">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produkTerlaris as $pt)
                                    <tr>
                                        <td class="fw-semibold">{{ $pt->nama_produk_snapshot }}</td>
                                        <td class="text-center"><span class="badge bg-primary">{{ $pt->total_terjual }}</span></td>
                                        <td class="text-end text-accent fw-bold">Rp {{ number_format($pt->total_pendapatan, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada produk terjual.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                        <a href="{{ route('mahasiswa.pesanan.index') }}" class="text-decoration-none small">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Pembeli</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesananTerbaru as $order)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $order->buyer->nama ?? 'Pembeli' }}</div>
                                            <small class="text-muted">{{ $order->kode_pesanan }}</small>
                                        </td>
                                        <td class="fw-bold text-accent">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($order->status_pesanan == 'menunggu_konfirmasi')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($order->status_pesanan == 'diproses')
                                                <span class="badge bg-primary">Diproses</span>
                                            @elseif($order->status_pesanan == 'siap_diambil')
                                                <span class="badge bg-success">Siap Diambil</span>
                                            @elseif($order->status_pesanan == 'selesai')
                                                <span class="badge bg-secondary">Selesai</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($order->status_pesanan) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada pesanan masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- CHART JS SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('omzetChart');
    
    if (ctx) {
        // PERBAIKAN: Mengambil data dari data-attribute, bukan dari sintaks PHP langsung
        const labels = JSON.parse(ctx.dataset.labels);
        const values = JSON.parse(ctx.dataset.values);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: values,
                    borderColor: '#f36b21', // Warna Accent PasarKarya
                    backgroundColor: 'rgba(243, 107, 33, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#0f1b38',
                    pointBorderColor: '#fff',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if(value === 0) return '0';
                                return 'Rp ' + (value/1000) + 'k';
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endsection