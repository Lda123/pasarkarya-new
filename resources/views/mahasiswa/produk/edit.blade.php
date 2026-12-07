@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4 border-bottom-0">
                    <h4 class="fw-bold text-primary-pk mb-0">
                        {{ $product->status_verifikasi == 'ditolak' ? 'Perbaiki & Ajukan Ulang Produk' : 'Edit Produk' }}
                    </h4>
                </div>
                <div class="card-body p-4">
                    
                    {{-- TAMPILKAN ALASAN PENOLAKAN JIKA ADA --}}
                    @if($product->status_verifikasi == 'ditolak' && $product->catatan_admin)
                        <div class="alert alert-danger mb-4 border-start border-danger border-4">
                            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Produk Anda Ditolak oleh Admin</h6>
                            <p class="mb-0 small text-dark">Alasan: <strong>{{ $product->catatan_admin }}</strong></p>
                            <hr class="my-2">
                            <p class="mb-0 small fst-italic">Silakan perbaiki data produk (terutama gambar/deskripsi) sesuai catatan di atas, lalu klik tombol <strong>Ajukan Ulang</strong>.</p>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.produk.update', $product->id_produk) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        {{-- Tampilkan Error Validasi --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id_kategori }}" {{ old('id_kategori', $product->id_kategori) == $cat->id_kategori ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}" required min="0">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stok</label>
                                <input type="number" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" required min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Gambar Produk (Biarkan kosong jika tidak diganti)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                
                                {{-- Perbaikan Logika Tampilan Gambar --}}
                                @if($product->gambar)
                                    @php
                                        if (Str::startsWith($product->gambar, 'http')) {
                                            $imgSrc = $product->gambar;
                                        } else {
                                            $imgSrc = asset('storage/products/' . $product->gambar);
                                        }
                                    @endphp
                                    <div class="mt-2">
                                        <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                                        <a href="{{ $imgSrc }}" target="_blank">
                                            <img src="{{ $imgSrc }}" alt="Preview" class="rounded shadow-sm" style="height: 80px; object-fit: cover;">
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded border">
                            <h6 class="fw-bold mb-3">Konfirmasi Persyaratan</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="status_penilaian" id="sudah_dinilai" value="sudah_dinilai" {{ $product->status_penilaian == 'sudah_dinilai' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="sudah_dinilai">Produk sudah dinilai</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="status_penilaian" id="belum_dinilai" value="belum_dinilai" {{ $product->status_penilaian == 'belum_dinilai' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="belum_dinilai">Produk belum dinilai</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="konfirmasi_izin" id="konfirmasi_izin" value="1" {{ $product->konfirmasi_izin ? 'checked' : '' }} required>
                                <label class="form-check-label" for="konfirmasi_izin">
                                    Saya menyatakan memiliki hak/izin untuk menjual produk ini.
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('mahasiswa.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                            
                            {{-- TOMBOL DINAMIS: AJUKAN ULANG vs PERBARUI --}}
                            @if($product->status_verifikasi == 'ditolak')
                                <button type="submit" class="btn btn-warning px-4 fw-bold text-dark">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Ajukan Ulang Produk
                                </button>
                            @else
                                <button type="submit" class="btn btn-pk px-4">
                                    Perbarui Produk
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection