@extends('layouts.app')

@section('title', 'Tentang — PasarKarya')

@section('content')
<div class="container py-5">
    
    {{-- HEADER / HERO SECTION --}}
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            {{-- Menampilkan Logo Icon, bukan teks biasa --}}
            <img src="{{ asset('images/logo-icon.png') }}" alt="PasarKarya Logo" class="mb-3" style="height: 100px;">
            <h2 class="fw-bold text-primary-pk mb-3">Tentang PasarKarya</h2>
            <p class="text-muted fs-5 mx-auto" style="max-width: 750px;">
                PasarKarya adalah website marketplace sederhana yang menjadi wadah bagi mahasiswa untuk memperkenalkan dan menjual produk fisik hasil karya mereka yang sudah selesai dinilai.
            </p>
        </div>
    </div>

    {{-- FITUR UTAMA (3 CARD DENGAN IKON) --}}
    <div class="row justify-content-center g-4 mb-5">
        {{-- Fitur 1 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle" style="width: 70px; height: 70px;">
                        <i class="bi bi-mortarboard-fill fs-2 text-primary-pk"></i>
                    </div>
                </div>
                <h5 class="fw-bold">Karya Mahasiswa</h5>
                <p class="text-muted small mb-0">Berbagai produk kreatif mulai dari kerajinan, alat sederhana, prototipe, hingga media pembelajaran.</p>
            </div>
        </div>

        {{-- Fitur 2 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle" style="width: 70px; height: 70px;">
                        <i class="bi bi-patch-check-fill fs-2 text-success"></i>
                    </div>
                </div>
                <h5 class="fw-bold">Telah Dinilai</h5>
                <p class="text-muted small mb-0">Produk yang tampil telah melewati proses penilaian akademik dan verifikasi oleh Admin PasarKarya.</p>
            </div>
        </div>

        {{-- Fitur 3 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle" style="width: 70px; height: 70px;">
                        <i class="bi bi-box-seam-fill fs-2 text-warning"></i>
                    </div>
                </div>
                <h5 class="fw-bold">Masih Layak Guna</h5>
                <p class="text-muted small mb-0">Memberikan kesempatan bagi produk karya mahasiswa untuk dimanfaatkan kembali oleh orang lain.</p>
            </div>
        </div>
    </div>

    {{-- VISI / PENUTUP --}}
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm bg-light p-4 p-md-5 text-center rounded-4">
                <p class="text-dark mb-4">
                    Melalui PasarKarya, calon pembeli dapat menemukan produk karya mahasiswa dengan mudah, sementara mahasiswa dapat mengelola produk dan pesanan mereka secara terpusat.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('catalog') }}" class="btn btn-pk px-4 py-2">
                        <i class="bi bi-bag me-1"></i> Lihat Katalog Produk
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection