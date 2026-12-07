@extends('layouts.app')

@section('title', 'Keranjang Saya')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Keranjang Saya</h2>
        <p class="text-muted">Pilih produk yang ingin kamu pesan, lalu lanjut ke checkout.</p>
    </div>

    @if($carts->isEmpty())
        <div class="card border-0 shadow-sm text-center p-5">
            <div class="mb-3">
                <i class="bi bi-cart-x display-3 text-secondary"></i>
            </div>
            <h5 class="fw-bold">Keranjang Masih Kosong</h5>
            <p class="text-muted">Kamu belum menambahkan produk ke keranjang.</p>
            <a href="{{ route('catalog') }}" class="btn btn-accent">
                <i class="bi bi-bag me-1"></i> Mulai Belanja
            </a>
        </div>
    @else

        {{-- FORM UTAMA: hanya untuk checkout (GET) --}}
        <form action="{{ route('pembeli.checkout.keranjang.create') }}" method="GET" id="checkoutForm">
            <div class="row g-4">

                {{-- Daftar Produk --}}
                <div class="col-lg-8">
                    @foreach($carts as $cart)
                        @php
                            $product = $cart->product;
                            $subtotal = $product->harga * $cart->jumlah;

                            $gambar = $product->gambar;
                            if (Str::startsWith($gambar, 'http')) {
                                $imgSrc = $gambar;
                            } elseif ($gambar) {
                                $imgSrc = asset('storage/' . $gambar);
                            } else {
                                $imgSrc = 'https://placehold.co/150x150/eeeeee/999?text=No+Image';
                            }
                        @endphp

                        <div class="card border-0 shadow-sm mb-3 cart-item"
                             data-cart-id="{{ $cart->id_keranjang }}"
                             data-harga="{{ (int) $product->harga }}"
                             data-stok="{{ (int) $product->stok }}">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center gap-3 flex-wrap flex-md-nowrap">

                                    {{-- CHECKBOX CHECKOUT --}}
                                    <div class="form-check m-0">
                                        <input type="checkbox"
                                               name="ids[]"
                                               value="{{ $cart->id_keranjang }}"
                                               class="form-check-input cart-checkbox"
                                               style="width:1.5rem;height:1.5rem;cursor:pointer;">
                                    </div>

                                    {{-- GAMBAR --}}
                                    <div style="flex-shrink:0;">
                                        <img src="{{ $imgSrc }}"
                                             alt="{{ $product->nama_produk }}"
                                             class="rounded"
                                             style="width:80px;height:80px;object-fit:cover;">
                                    </div>

                                    {{-- INFO --}}
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">{{ $product->nama_produk }}</h6>
                                        <p class="text-muted small mb-0">
                                            {{ $product->category->nama_kategori ?? 'Tanpa Kategori' }} | Penjual: {{ $product->seller->nama ?? '-' }}
                                        </p>
                                        <p class="fw-semibold text-primary mb-0 mt-1">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    {{-- JUMLAH & AKSI --}}
                                    <div class="cart-item-actions">

                                        <div class="input-group input-group-sm mb-2">
                                            <input type="number"
                                                   class="form-control cart-qty"
                                                   value="{{ $cart->jumlah }}"
                                                   min="1"
                                                   max="{{ $product->stok }}"
                                                   required>
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-update-qty"
                                                    title="Perbarui">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </div>

                                        {{-- Tombol Hapus: picu modal konfirmasi --}}
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm w-100 btn-delete-item"
                                                data-id="{{ $cart->id_keranjang }}"
                                                data-name="{{ $product->nama_produk }}">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>

                                        <div class="text-end mt-2">
                                            <small class="text-muted">Subtotal</small>
                                            <div class="fw-bold text-accent subtotal-text">
                                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Ringkasan --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top:100px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Ringkasan</h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total Item Terpilih</span>
                                <span class="fw-semibold" id="totalItem">0 item</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total Terpilih</span>
                                <span class="fw-bold text-primary fs-5" id="totalHarga">Rp 0</span>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2" id="btnCheckout" disabled>
                                <i class="bi bi-credit-card me-2"></i> Lanjut ke Checkout
                            </button>

                            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary w-100 mt-3">
                                Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </form>

        {{-- Form delete terpisah --}}
        @foreach($carts as $cart)
            <form id="delete-form-{{ $cart->id_keranjang }}"
                  action="{{ route('pembeli.keranjang.destroy', $cart->id_keranjang) }}"
                  method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

    @endif

</div>

{{-- MODAL KONFIRMASI HAPUS (GLOBAL) — style sama seperti Produk Saya --}}
@if(!$carts->isEmpty())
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
                <p class="text-muted" id="deleteMessage">Produk akan dihapus dari keranjang.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-4" id="btnConfirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const items          = document.querySelectorAll('.cart-item');
    const checkboxes     = document.querySelectorAll('.cart-checkbox');
    const totalHargaEl   = document.getElementById('totalHarga');
    const totalItemEl    = document.getElementById('totalItem');
    const btnCheckout    = document.getElementById('btnCheckout');

    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    // Tandai input qty merah jika < 1 atau > stok
    function markQtyValidity(qtyInput, stok) {
        const jumlah = parseInt(qtyInput.value) || 0;
        const invalid = jumlah < 1 || (stok > 0 && jumlah > stok);

        qtyInput.classList.toggle('is-invalid', invalid);
        if (invalid) {
            qtyInput.setAttribute('title', stok > 0 ? `Maksimal ${stok} item` : 'Stok habis');
        } else {
            qtyInput.removeAttribute('title');
        }
    }

    // Simpan qty ke server via AJAX
    function saveQty(cartId, jumlah, stok, onDone) {
        if (jumlah < 1) jumlah = 1;
        if (stok > 0 && jumlah > stok) jumlah = stok;

        fetch(`{{ url('pembeli/keranjang') }}/${cartId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ _method: 'PUT', jumlah: jumlah }),
        })
        .then(res => res.json())
        .then(data => onDone && onDone(data))
        .catch(() => onDone && onDone({ success: false, message: 'Kesalahan jaringan.' }));
    }

    // Hitung ulang total + validitas + subtotal
    function recalc() {
        let total = 0;
        let itemCount = 0;

        items.forEach(item => {
            const cb       = item.querySelector('.cart-checkbox');
            const qtyInput = item.querySelector('.cart-qty');
            const harga    = parseInt(item.dataset.harga) || 0;
            const stok     = parseInt(item.dataset.stok) || 0;
            const qty      = parseInt(qtyInput.value) || 0;

            // Validitas & subtotal per baris
            markQtyValidity(qtyInput, stok);
            const subEl = item.querySelector('.subtotal-text');
            if (subEl) subEl.textContent = rupiah(harga * qty);

            if (cb.checked) {
                total += harga * qty;
                itemCount += qty;
            }
        });

        if (totalHargaEl) totalHargaEl.textContent = rupiah(total);
        if (totalItemEl)  totalItemEl.textContent  = itemCount + ' item';

        const adaYangInvalid = document.querySelectorAll('.cart-qty.is-invalid').length > 0;
        if (btnCheckout) btnCheckout.disabled = itemCount === 0 || adaYangInvalid;
    }

    // Listener per item
    items.forEach(item => {
        const cartId    = item.dataset.cartId;
        const stok      = parseInt(item.dataset.stok) || 0;
        const qtyInput  = item.querySelector('.cart-qty');
        const btnUpdate = item.querySelector('.btn-update-qty');

        // Input: recalc sudah memanggil markQtyValidity
        qtyInput.addEventListener('input', recalc);

        // Auto-save saat blur
        qtyInput.addEventListener('blur', function () {
            const jumlah = parseInt(qtyInput.value) || 1;

            if (stok > 0 && jumlah > stok) return; // sudah merah, jangan simpan
            if (jumlah == qtyInput.defaultValue) return;

            btnUpdate && (btnUpdate.disabled = true);

            saveQty(cartId, jumlah, stok, function (data) {
                btnUpdate && (btnUpdate.disabled = false);
                if (data.success) {
                    qtyInput.defaultValue = jumlah;
                    recalc();
                } else {
                    alert(data.message || 'Gagal menyimpan jumlah.');
                }
            });
        });

        // Tombol update manual (tetap berguna: simpan tanpa perlu blur)
        if (!btnUpdate) return;
        btnUpdate.addEventListener('click', function () {
            const jumlah = parseInt(qtyInput.value) || 1;

            if (jumlah < 1 || (stok > 0 && jumlah > stok)) {
                markQtyValidity(qtyInput, stok);
                return;
            }

            btnUpdate.disabled = true;
            btnUpdate.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            saveQty(cartId, jumlah, stok, function (data) {
                btnUpdate.disabled = false;
                btnUpdate.innerHTML = '<i class="bi bi-arrow-clockwise"></i>';
                if (data.success) {
                    qtyInput.defaultValue = jumlah;
                    recalc();
                } else {
                    alert(data.message || 'Gagal menyimpan jumlah.');
                }
            });
        });
    });

    // Checkbox: recalc
    checkboxes.forEach(cb => cb.addEventListener('change', recalc));

    // Modal hapus
    const deleteModalEl    = document.getElementById('deleteModal');
    const btnConfirmDelete = document.getElementById('btnConfirmDelete');
    let formToSubmit       = null;

    if (deleteModalEl && btnConfirmDelete) {
        const deleteModal = new bootstrap.Modal(deleteModalEl);

        document.querySelectorAll('.btn-delete-item').forEach(btn => {
            btn.addEventListener('click', function () {
                const id   = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');

                document.getElementById('deleteMessage').innerHTML =
                    `Produk <strong>"${name}"</strong> akan dihapus dari keranjang.`;

                formToSubmit = document.getElementById('delete-form-' + id);
                deleteModal.show();
            });
        });

        btnConfirmDelete.addEventListener('click', function () {
            if (formToSubmit) formToSubmit.submit();
        });
    }

    // Hitung awal
    recalc();
});
</script>
@endpush