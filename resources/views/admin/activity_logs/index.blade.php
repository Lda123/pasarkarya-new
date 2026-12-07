@extends('layouts.app')

@section('title', 'Log Aktivitas - Admin PasarKarya')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Log Aktivitas
            </h2>
            <p class="text-muted mb-0">
                Pantau seluruh aktivitas pengguna di platform PasarKarya.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-activity fs-3 text-primary"></i>
                    </div>

                    <div>
                        <div class="text-muted small fw-semibold">
                            Total Aktivitas Tercatat
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($totalAktivitas) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3 me-3">
                        <i class="bi bi-calendar-check fs-3 text-success"></i>
                    </div>

                    <div>
                        <div class="text-muted small fw-semibold">
                            Aktivitas Hari Ini
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($aktivitasHariIni) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER & PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">

            <form method="GET"
                  action="{{ route('admin.aktivitas.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Cari Aktivitas
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control border-start-0"
                               placeholder="Nama pengguna, aktivitas, produk..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori }}"
                                {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('admin.aktivitas.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL LOG AKTIVITAS --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">
                        Riwayat Aktivitas Pengguna
                    </h5>

                    <p class="text-muted small mb-0">
                        Daftar aktivitas terbaru yang tercatat di sistem.
                    </p>
                </div>

                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                    {{ $logs->total() }} data
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            @if($logs->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">Pengguna</th>
                                <th class="px-3 py-3">Kategori</th>
                                <th class="px-3 py-3">Aktivitas</th>
                                <th class="px-3 py-3">Detail</th>
                                <th class="px-3 py-3">Target</th>
                                <th class="px-3 py-3">Waktu</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($logs as $log)
                                <tr>

                                    {{-- PENGGUNA --}}
                                    <td class="px-4 py-3">
                                        <div class="fw-semibold text-dark">
                                            {{ $log->nama_pengguna ?? 'Pengguna tidak diketahui' }}
                                        </div>

                                        @php
                                            $roleColor = match($log->role) {
                                                'admin' => 'danger',
                                                'mahasiswa' => 'primary',
                                                'pembeli' => 'success',
                                                default => 'secondary'
                                            };
                                        @endphp

                                        <span class="badge bg-{{ $roleColor }} bg-opacity-10 text-{{ $roleColor }} mt-1">
                                            {{ ucfirst($log->role ?? 'Unknown') }}
                                        </span>
                                    </td>

                                    {{-- KATEGORI --}}
                                    <td class="px-3 py-3">
                                        @php
                                            $categoryColor = match(strtolower($log->kategori)) {
                                                'verifikasi' => 'warning',
                                                'produk' => 'primary',
                                                'pesanan' => 'success',
                                                'pengguna' => 'info',
                                                'sistem' => 'dark',
                                                default => 'secondary'
                                            };
                                        @endphp

                                        <span class="badge bg-{{ $categoryColor }} bg-opacity-10 text-{{ $categoryColor }} px-3 py-2 rounded-pill">
                                            {{ $log->kategori }}
                                        </span>
                                    </td>

                                    {{-- AKTIVITAS --}}
                                    <td class="px-3 py-3">
                                        <div class="fw-semibold">
                                            {{ $log->aktivitas }}
                                        </div>
                                    </td>

                                    {{-- DETAIL --}}
                                    <td class="px-3 py-3">
                                        <div class="text-muted small"
                                             style="min-width: 200px; max-width: 320px;">
                                            {{ $log->deskripsi ?? '-' }}
                                        </div>
                                    </td>

                                    {{-- TARGET --}}
                                    <td class="px-3 py-3">
                                        @if($log->target_nama)
                                            <div class="fw-medium">
                                                {{ $log->target_nama }}
                                            </div>

                                            @if($log->target_id)
                                                <small class="text-muted">
                                                    ID: {{ $log->target_id }}
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- WAKTU --}}
                                    <td class="px-3 py-3 text-nowrap">
                                        <div class="fw-medium">
                                            {{ $log->created_at?->format('d/m/Y') ?? '-' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $log->created_at?->format('H:i:s') ?? '-' }}
                                        </small>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="text-center py-5 px-3">
                    <div class="mb-3">
                        <i class="bi bi-inbox display-3 text-muted opacity-50"></i>
                    </div>

                    <h5 class="fw-bold">Belum Ada Aktivitas</h5>

                    <p class="text-muted mb-0">
                        Belum ada aktivitas yang cocok dengan pencarian atau filter kamu.
                    </p>
                </div>

            @endif

        </div>

        {{-- PAGINATION --}}
        @if($logs->hasPages())
            <div class="card-footer bg-white border-0 px-3 px-md-4 py-3">
                {{ $logs->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>
@endsection
