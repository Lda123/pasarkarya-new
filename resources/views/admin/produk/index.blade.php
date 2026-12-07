@extends('layouts.app')

@section('title', 'Verifikasi Produk')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="fw-bold text-primary-pk mb-0">Antrean Verifikasi Produk</h3>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    {{-- TABEL VERIFIKASI --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 130px;">Gambar</th>
                        <th>Produk & Penjual</th>
                        <th>Kategori</th>
                        <th>Harga / Stok</th>
                        <th class="text-center" style="min-width: 200px;">Aksi Verifikasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $p)
                    <tr>

                        {{-- FOTO PRODUK --}}
                        <td class="ps-4">
                            @php
                                // LOGIKA GAMBAR: Cek apakah link http atau file lokal
                                if (Str::startsWith($p->gambar, 'http')) {
                                    $imgSrc = $p->gambar;
                                } elseif ($p->gambar) {
                                    $imgSrc = asset('storage/products/' . $p->gambar);
                                } else {
                                    $imgSrc = 'https://placehold.co/300x300/eeeeee/999?text=No+Image';
                                }
                            @endphp
                            <img
                                src="{{ $imgSrc }}"
                                alt="{{ $p->nama_produk }}"
                                class="rounded-3 shadow-sm"
                                style="width: 90px; height: 90px; object-fit: cover; cursor: pointer;"
                                data-bs-toggle="modal"
                                data-bs-target="#imageModal{{ $p->id_produk }}">
                        </td>

                        {{-- INFORMASI PRODUK --}}
                        <td>
                            <div class="fw-bold mb-1">{{ $p->nama_produk }}</div>
                            <small class="text-muted">
                                <i class="bi bi-person-circle"></i>
                                Oleh: {{ $p->seller->nama ?? 'Penjual' }}
                            </small>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            {{ $p->category->nama_kategori ?? '-' }}
                        </td>

                        {{-- HARGA DAN STOK --}}
                        <td>
                            <div class="fw-bold text-accent">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </div>
                            <small class="text-muted">
                                Stok: {{ $p->stok }}
                            </small>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2 flex-wrap">

                                {{-- SETUJUI --}}
                                <form action="{{ route('admin.produk.approve', $p->id_produk) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                </form>

                                {{-- TOLAK --}}
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal{{ $p->id_produk }}">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                            Tidak ada produk yang menunggu verifikasi.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL FOTO DAN MODAL PENOLAKAN DILETAKKAN DI LUAR TABEL --}}
    @foreach($products as $p)

        {{-- MODAL PERBESAR FOTO --}}
        <div class="modal fade" id="imageModal{{ $p->id_produk }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 bg-transparent shadow-none">
                    <div class="modal-body text-center p-0">
                        @php
                            $modalImgSrc = Str::startsWith($p->gambar, 'http') ? $p->gambar : ($p->gambar ? asset('storage/products/' . $p->gambar) : 'https://placehold.co/600x600/eeeeee/999?text=No+Image');
                        @endphp
                        <img
                            src="{{ $modalImgSrc }}"
                            alt="{{ $p->nama_produk }}"
                            class="img-fluid rounded-3 shadow"
                            style="max-height: 85vh; object-fit: contain; background: white;">
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL PENOLAKAN --}}
        <div class="modal fade" id="rejectModal{{ $p->id_produk }}" tabindex="-1" aria-labelledby="rejectLabel{{ $p->id_produk }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">

                    <form action="{{ route('admin.produk.reject', $p->id_produk) }}" method="POST">
                        @csrf

                        {{-- HEADER MODAL --}}
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="rejectLabel{{ $p->id_produk }}">
                                <i class="bi bi-exclamation-circle text-danger"></i>
                                Tolak Produk
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        {{-- ISI MODAL --}}
                        <div class="modal-body">

                            <div class="alert alert-warning rounded-3 small">
                                Produk tidak akan dihapus dari database. Mahasiswa dapat memperbaiki produk berdasarkan catatan yang diberikan.
                            </div>

                            <div class="mb-3">
                                <span class="text-muted small">Nama Produk</span>
                                <div class="fw-semibold">{{ $p->nama_produk }}</div>
                            </div>

                            <div class="mb-3">
                                <label for="catatanAdmin{{ $p->id_produk }}" class="form-label fw-semibold">
                                    Alasan Penolakan
                                </label>
                                <textarea
                                    name="catatan_admin"
                                    id="catatanAdmin{{ $p->id_produk }}"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Tuliskan alasan produk ditolak agar mahasiswa dapat memperbaikinya..."
                                    required></textarea>
                            </div>

                        </div>

                        {{-- FOOTER MODAL --}}
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-lg"></i> Kirim Penolakan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    @endforeach

</div>
@endsection