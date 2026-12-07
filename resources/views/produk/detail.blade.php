@extends('layouts.app')

@section('title', $product->nama_produk . ' — PasarKarya')

@section('content')

<div class="container py-4 product-detail">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('catalog') }}" class="text-decoration-none text-muted">Katalog</a>
            </li>
            <li class="breadcrumb-item active">
                {{ $product->nama_produk }}
            </li>
        </ol>
    </nav>

    {{-- align-items-stretch MEMBUAT TINGGI KIRI & KANAN SAMA --}}
    <div class="row g-4 align-items-stretch">
        
        {{-- KIRI: GAMBAR --}}
        <div class="col-lg-5 mb-3 mb-lg-0">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white">
                <div class="product-image-frame d-flex align-items-center justify-content-center h-100 p-2">
                    <img
                        src="{{ Str::startsWith($product->gambar, 'http')
                            ? $product->gambar
                            : ($product->gambar
                                ? asset('storage/products/' . $product->gambar)
                                : 'https://placehold.co/600x600/eeeeee/999?text=' . urlencode($product->nama_produk)) }}"
                        alt="{{ $product->nama_produk }}"
                        style="width: 100%; height: 100%; object-fit: contain; max-height: 500px;"
                    >
                </div>
            </div>
        </div>

        {{-- KANAN: INFORMASI --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 p-lg-5 d-flex flex-column">
                    
                    {{-- Kategori & Status --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-light text-dark border px-3 py-2">
                            {{ $product->category->nama_kategori }}
                        </span>
                        <span class="badge {{ $product->stok > 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                            {{ $product->stok > 0 ? 'Tersedia' : 'Habis' }}
                        </span>
                    </div>

                    {{-- Judul --}}
                    <h2 class="fw-bold text-primary-pk mb-2">{{ $product->nama_produk }}</h2>

                    {{-- Penjual --}}
                    <div class="d-flex align-items-center gap-2 text-muted mb-4 pb-3 border-bottom">
                        <i class="bi bi-shop"></i>
                        <span>Dijual oleh: <strong class="text-dark">{{ $product->seller->nama }}</strong></span>
                    </div>

                    {{-- Harga --}}
                    <div class="mb-4">
                        <span class="text-muted small d-block mb-1">Harga Produk</span>
                        <h3 class="fw-bold text-accent mb-0">Rp {{ number_format($product->harga, 0, ',', '.') }}</h3>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4 flex-grow-1">
                        <h6 class="fw-bold mb-2">Deskripsi Produk</h6>
                        
                        @php
                            $deskripsi = trim($product->deskripsi ?? 'Tidak ada deskripsi.');
                            $isLong = mb_strlen($deskripsi) > 250;
                            $shortDeskripsi = $isLong ? Str::limit($deskripsi, 250) : $deskripsi;
                        @endphp

                        @if($isLong)
                            <div id="shortDescription">
                                <div class="text-muted" style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
                                    {!! nl2br(e($shortDeskripsi)) !!}
                                </div>
                                <button class="btn btn-link p-0 text-decoration-none fw-bold text-accent mt-2" type="button" onclick="toggleDescription()" style="font-size: 0.9rem;">
                                    Baca Selengkapnya <i class="bi bi-chevron-down ms-1"></i>
                                </button>
                            </div>

                            <div id="fullDescription" style="display: none;">
                                <div class="text-muted" style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
                                    {!! nl2br(e($deskripsi)) !!}
                                </div>
                                <button class="btn btn-link p-0 text-decoration-none fw-bold text-accent mt-2" type="button" onclick="toggleDescription()" style="font-size: 0.9rem;">
                                    Tutup <i class="bi bi-chevron-up ms-1"></i>
                                </button>
                            </div>
                        @else
                            <div class="text-muted" style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
                                {!! nl2br(e($deskripsi)) !!}
                            </div>
                        @endif
                    </div>

                    {{-- Stok & Tombol --}}
                    <div class="mt-auto pt-4 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted"><i class="bi bi-box-seam me-1"></i> Sisa Stok</span>
                            <span class="fw-bold fs-5">{{ $product->stok }} unit</span>
                        </div>

                        @if($product->stok > 0)
                            @auth
                                @if(auth()->user()->role === 'pembeli')
                                    <form action="{{ route('pembeli.keranjang.store', $product->id_produk) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-pk w-100 py-3 shadow-sm">
                                            <i class="bi bi-cart-plus me-2"></i> Tambahkan ke Keranjang
                                        </button>
                                    </form>
                                    <a href="{{ route('pembeli.keranjang.index') }}" class="btn btn-outline-primary w-100 py-2 mt-2">
                                        <i class="bi bi-cart me-2"></i> Lihat Keranjang
                                    </a>
                                @else
                                    <button class="btn btn-secondary w-100 py-3" disabled>
                                        Hanya Pembeli yang bisa memesan
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-pk w-100 py-3 shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Login untuk Menambahkan ke Keranjang
                                </a>
                            @endauth
                        @else
                            <button class="btn btn-secondary w-100 py-3" disabled>
                                <i class="bi bi-cart-x me-2"></i> Stok Habis
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Toggle Deskripsi --}}
<script>
    function toggleDescription() {
        const shortDesc = document.getElementById('shortDescription');
        const fullDesc = document.getElementById('fullDescription');

        if (shortDesc.style.display === 'none') {
            shortDesc.style.display = 'block';
            fullDesc.style.display = 'none';
        } else {
            shortDesc.style.display = 'none';
            fullDesc.style.display = 'block';
        }
    }
</script>

@endsection