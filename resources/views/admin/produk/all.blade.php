@extends('layouts.app')

@section('title', 'Kelola Semua Produk')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary-pk mb-0">Kelola Semua Produk</h3>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Penjual</th>
                        <th>Harga / Stok</th>
                        <th>Status</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                @php
                                    if (Str::startsWith($p->gambar, 'http')) {
                                        $imgSrc = $p->gambar;
                                    } elseif ($p->gambar) {
                                        $imgSrc = asset('storage/products/' . $p->gambar);
                                    } else {
                                        $imgSrc = 'https://placehold.co/50x50/eeeeee/999?text=No';
                                    }
                                @endphp
                                <img src="{{ $imgSrc }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold">{{ $p->nama_produk }}</div>
                                    <small class="text-muted">{{ $p->category->nama_kategori ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->seller->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }} / {{ $p->stok }}</td>
                        <td>
                            @if($p->status_verifikasi == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($p->status_verifikasi == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                {{-- Tombol Detail (Memicu Modal) --}}
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $p->id_produk }}" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>

                                {{-- Tombol Edit (Pindah Halaman) --}}
                                <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="btn btn-sm btn-outline-primary" title="Edit Produk">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Tombol Hapus (Memicu Modal) --}}
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete" 
                                        data-id="{{ $p->id_produk }}" 
                                        data-name="{{ $p->nama_produk }}" 
                                        title="Hapus Paksa">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- MODAL DETAIL PRODUK --}}
                    <div class="modal fade" id="detailModal{{ $p->id_produk }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow rounded-4">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Detail Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row">
                                        <div class="col-md-5 text-center mb-3">
                                            <img src="{{ $imgSrc }}" class="img-fluid rounded shadow-sm" style="max-height: 250px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-7">
                                            <h4 class="fw-bold text-primary-pk">{{ $p->nama_produk }}</h4>
                                            <p class="text-muted small mb-2">Kategori: {{ $p->category->nama_kategori ?? '-' }}</p>
                                            <h5 class="fw-bold text-accent mb-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</h5>
                                            
                                            <h6 class="fw-bold mt-4">Deskripsi Produk:</h6>
                                            <p class="text-muted" style="text-align: justify;">{{ $p->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                            
                                            <hr>
                                            <p class="mb-1"><strong>Penjual:</strong> {{ $p->seller->nama ?? '-' }}</p>
                                            <p class="mb-1"><strong>Sisa Stok:</strong> {{ $p->stok }} unit</p>
                                            <p class="mb-0"><strong>Status:</strong> {{ ucfirst($p->status_verifikasi) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL HAPUS GLOBAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--pk-primary);">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold">Apakah Anda yakin?</h5>
                <p class="text-muted" id="deleteMessage">Produk akan dihapus secara permanen dari sistem.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-4" id="btnConfirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

{{-- FORM HAPUS TERSEMBUNYI --}}
<form id="deleteForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModalEl = document.getElementById('deleteModal');
        const deleteModal = new bootstrap.Modal(deleteModalEl);
        const btnConfirmDelete = document.getElementById('btnConfirmDelete');
        const deleteForm = document.getElementById('deleteForm');
        
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                // Ubah pesan di modal
                document.getElementById('deleteMessage').innerHTML = `Produk <strong>"${name}"</strong> akan dihapus secara permanen dari sistem.`;
                
                // Atur action URL untuk form hapus
                deleteForm.action = `/admin/produk/${id}`;
                
                deleteModal.show();
            });
        });

        btnConfirmDelete.addEventListener('click', function() {
            deleteForm.submit();
        });
    });
</script>
@endpush