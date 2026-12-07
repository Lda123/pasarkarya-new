@extends('layouts.app')

@section('title', 'Edit Produk (Admin)')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-4 border-bottom-0">
                    <h4 class="fw-bold text-primary-pk mb-0">Edit Produk (Mode Admin)</h4>
                    <p class="text-muted small mb-0 mt-1">Anda mengedit produk milik: <strong>{{ $product->seller->nama ?? '-' }}</strong></p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.produk.update', $product->id_produk) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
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

                        <div class="mb-3">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" required min="0">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.produk.all') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-pk px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection