@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary-pk mb-1">Kelola Kategori</h3>
            <p class="text-muted mb-0">Tambah, ubah, dan kelola kategori produk beserta ikonnya.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Tambah Kategori</h5>
        </div>

        <div class="card-body px-4 pb-4">
            <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Makanan" value="{{ old('nama_kategori') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi kategori" value="{{ old('deskripsi') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Ikon / Gambar (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR KATEGORI --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Daftar Kategori</h5>
        </div>

        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th width="80" class="text-center">Ikon</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @php
                                        $imgSrc = null;
                                        if ($category->gambar) {
                                            if (\Illuminate\Support\Str::startsWith($category->gambar, 'http')) {
                                                $imgSrc = $category->gambar; // Jika dari URL seeder
                                            } else {
                                                $imgSrc = asset('images/categories/' . $category->gambar); // Dari folder public
                                            }
                                        }
                                    @endphp

                                    @if($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $category->nama_kategori }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center mx-auto" style="width: 40px; height: 40px; font-weight: bold;">
                                            {{ strtoupper(substr($category->nama_kategori, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $category->nama_kategori }}</td>
                                <td>{{ $category->deskripsi ?: '-' }}</td>
                                <td>
                                    @if($category->status === 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm btn-edit"
                                            data-id="{{ $category->id_kategori }}"
                                            data-nama="{{ $category->nama_kategori }}"
                                            data-deskripsi="{{ $category->deskripsi }}"
                                            data-status="{{ $category->status }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm btn-delete"
                                            data-id="{{ $category->id_kategori }}"
                                            data-name="{{ $category->nama_kategori }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                    <form id="delete-form-{{ $category->id_kategori }}" action="{{ route('admin.kategori.destroy', $category->id_kategori) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <form id="edit-form-{{ $category->id_kategori }}" action="{{ route('admin.kategori.update', $category->id_kategori) }}" method="POST" class="d-none" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT ==================== --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--pk-primary);">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" id="editNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea id="editDeskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Ikon / Gambar (Opsional)</label>
                    <input type="file" id="editGambar" class="form-control" accept="image/*">
                    <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="editStatus" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary px-4" id="btnConfirmEdit">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL HAPUS ==================== --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--pk-primary);">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold">Apakah Anda yakin?</h5>
                <p class="text-muted" id="deleteMessage">Kategori akan dihapus secara permanen.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-4" id="btnConfirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ==================== EDIT ====================
    const editModalEl = document.getElementById('editModal');
    const editModal   = new bootstrap.Modal(editModalEl);
    let currentEditId = null;

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            currentEditId = this.dataset.id;
            document.getElementById('editNama').value      = this.dataset.nama || '';
            document.getElementById('editDeskripsi').value = this.dataset.deskripsi || '';
            document.getElementById('editStatus').value    = this.dataset.status || 'aktif';
            document.getElementById('editGambar').value    = ''; // Reset input file
            editModal.show();
        });
    });

    document.getElementById('btnConfirmEdit').addEventListener('click', function () {
        if (!currentEditId) return;

        const form = document.getElementById('edit-form-' + currentEditId);
        if (!form) return;

        // Bersihkan input dinamis sebelumnya
        form.querySelectorAll('.dynamic-input').forEach(el => el.remove());

        // Ambil data text dari modal
        const fields = {
            nama_kategori: document.getElementById('editNama').value,
            deskripsi:     document.getElementById('editDeskripsi').value,
            status:        document.getElementById('editStatus').value,
        };

        Object.entries(fields).forEach(([name, value]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            input.classList.add('dynamic-input');
            form.appendChild(input);
        });

        // Handle File Upload
        const fileInput = document.getElementById('editGambar');
        if (fileInput.files.length > 0) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(fileInput.files[0]);
            
            const fileClone = document.createElement('input');
            fileClone.type = 'file';
            fileClone.name = 'gambar';
            fileClone.files = dataTransfer.files;
            fileClone.classList.add('dynamic-input');
            fileClone.style.display = 'none';
            
            form.appendChild(fileClone);
        }

        form.submit();
    });

    // ==================== HAPUS ====================
    const deleteModalEl   = document.getElementById('deleteModal');
    const deleteModal     = new bootstrap.Modal(deleteModalEl);
    const btnConfirmDelete = document.getElementById('btnConfirmDelete');
    let deleteFormToSubmit = null;

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const name = this.dataset.name;
            document.getElementById('deleteMessage').innerHTML = `Kategori <strong>"${name}"</strong> akan dihapus secara permanen.`;
            deleteFormToSubmit = document.getElementById('delete-form-' + id);
            deleteModal.show();
        });
    });

    btnConfirmDelete.addEventListener('click', function () {
        if (deleteFormToSubmit) deleteFormToSubmit.submit();
    });
});
</script>
@endpush