
@extends('layouts.app')

@section('title', 'Pesanan Masuk')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary-pk mb-0">Pesanan Masuk</h3>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pembeli, Kontak & Alamat</th>
                        <th>Produk & Total</th>
                        <th>Status</th>
                        <th width="180" class="text-center">Aksi (Ubah Status)</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $o)
                    <tr>
                        {{-- KODE PESANAN --}}
                        <td>
                            <div class="fw-bold">{{ $o->kode_pesanan }}</div>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($o->tanggal_pesanan)->format('d M Y, H:i') }}
                            </small>
                        </td>

                        {{-- DATA PEMBELI, KONTAK, ALAMAT DAN WHATSAPP --}}
                        <td>
                            <div class="fw-semibold">
                                {{ $o->buyer->nama ?? 'Pembeli' }}
                            </div>

                            {{-- NOMOR HP --}}
                            <small class="text-muted d-block mb-2">
                                <i class="bi bi-whatsapp me-1"></i>
                                {{ $o->no_hp_pembeli ?? $o->buyer->no_hp ?? '-' }}
                            </small>

                            {{-- ALAMAT LENGKAP PEMBELI --}}
                                <div class="small mb-2">
                                    <div class="fw-semibold text-dark mb-1">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        Alamat Pengiriman
                                    </div>

                                    <div class="text-muted" style="max-width: 300px; line-height: 1.6;">
                                        {{-- Alamat jalan --}}
                                        @if($o->alamat_jalan)
                                            {{ $o->alamat_jalan }}
                                        @endif

                                        {{-- RT / RW --}}
                                        @if($o->rt || $o->rw)
                                            <br>
                                            RT {{ $o->rt ?? '-' }} / RW {{ $o->rw ?? '-' }}
                                        @endif

                                        {{-- Desa / Kelurahan --}}
                                        @if($o->desa_kelurahan)
                                            <br>{{ $o->desa_kelurahan }}
                                        @endif

                                        {{-- Kecamatan --}}
                                        @if($o->kecamatan)
                                            <br>Kec. {{ $o->kecamatan }}
                                        @endif

                                        {{-- Kota / Kabupaten --}}
                                        @if($o->kota_kabupaten)
                                            <br>{{ $o->kota_kabupaten }}
                                        @endif

                                        {{-- Kode Pos --}}
                                        @if($o->kode_pos)
                                            <br>{{ $o->kode_pos }}
                                        @endif

        {{-- Patokan Lokasi --}}
        @if($o->patokan_lokasi)
            <br>
            <span class="text-secondary">
                <i class="bi bi-signpost-2 me-1"></i>
                Patokan: {{ $o->patokan_lokasi }}
            </span>
        @endif

        {{-- Jika semua alamat kosong --}}
        @if(
            !$o->alamat_jalan &&
            !$o->rt &&
            !$o->rw &&
            !$o->desa_kelurahan &&
            !$o->kecamatan &&
            !$o->kota_kabupaten &&
            !$o->kode_pos &&
            !$o->patokan_lokasi
        )
            <span class="text-danger">Alamat belum tersedia</span>
        @endif
    </div>
</div>

                            @php
                                // Ambil nomor dari pesanan, jika kosong ambil dari profil pembeli
                                $noHpPembeli = $o->no_hp_pembeli ?? $o->buyer->no_hp ?? '';

                                // Bersihkan nomor dari spasi, simbol +, strip, dan karakter lain
                                $waNumberPembeli = preg_replace('/[^0-9]/', '', $noHpPembeli);

                                // Ubah format nomor Indonesia menjadi format internasional
                                if (str_starts_with($waNumberPembeli, '0')) {
                                    $waNumberPembeli = '62' . substr($waNumberPembeli, 1);
                                } elseif (str_starts_with($waNumberPembeli, '8')) {
                                    $waNumberPembeli = '62' . $waNumberPembeli;
                                }

                                // Pesan WhatsApp otomatis
                                $pesanPembeli = "Halo " . ($o->buyer->nama ?? 'Pembeli') .
                                    ", saya penjual di PasarKarya. Pesanan Anda dengan kode " .
                                    $o->kode_pesanan .
                                    " sudah saya terima. Kapan Anda ingin mengambil barangnya?";
                            @endphp

                            @if(!empty($waNumberPembeli))
                                <a href="https://wa.me/{{ $waNumberPembeli }}?text={{ urlencode($pesanPembeli) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-whatsapp"></i> Chat Pembeli
                                </a>
                            @else
                                <span class="text-muted small">
                                    Nomor WhatsApp belum tersedia
                                </span>
                            @endif
                        </td>

                        {{-- PRODUK DAN TOTAL HARGA --}}
                        <td>
                            @foreach($o->items as $item)
                                <div>{{ $item->nama_produk_snapshot }} ({{ $item->jumlah }}x)</div>
                            @endforeach

                            <div class="fw-bold text-accent mt-1">
                                Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                            </div>
                        </td>

                        {{-- STATUS PESANAN --}}
                        <td>
                            @if($o->status_pesanan == 'menunggu_konfirmasi')
                                <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                            @elseif($o->status_pesanan == 'diterima')
                                <span class="badge bg-info text-dark">Diterima</span>
                            @elseif($o->status_pesanan == 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif($o->status_pesanan == 'siap_diambil' || $o->status_pesanan == 'siap_diantar')
                                <span class="badge bg-success">Siap Diambil</span>
                            @elseif($o->status_pesanan == 'selesai')
                                <span class="badge bg-secondary">Selesai</span>
                            @elseif($o->status_pesanan == 'dibatalkan')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @elseif($o->status_pesanan == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                        {{-- AKSI UPDATE STATUS --}}
                        <td class="text-center">
                            @php
                                // Opsi yang boleh dipilih penjual berdasarkan status sekarang
                                $opsiPenjual = match ($o->status_pesanan) {
                                    'menunggu_konfirmasi' => [
                                        'diterima' => 'Terima Pesanan',
                                        'ditolak'  => 'Tolak Pesanan',
                                    ],
                                    'diterima' => [
                                        'diproses' => 'Proses',
                                    ],
                                    'diproses' => [
                                        'siap_diambil' => 'Siap Diambil',
                                    ],
                                    default => [], // siap_diambil, selesai, ditolak, dibatalkan → tidak ada aksi
                                };
                            @endphp

                            @if(empty($opsiPenjual))
                                <span class="text-muted small">
                                    @if(in_array($o->status_pesanan, ['selesai', 'ditolak', 'dibatalkan']))
                                        <i class="bi bi-lock"></i> Status final
                                    @else
                                        <i class="bi bi-hourglass-split"></i> Menunggu pembeli konfirmasi
                                    @endif
                                </span>
                            @else
                                <form action="{{ route('mahasiswa.pesanan.updateStatus', $o->id_pesanan) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <select name="status_pesanan"
                                            class="form-select form-select-sm"
                                            onchange="if(this.value) this.form.submit()">
                                        <option value="" selected disabled>— Pilih Aksi —</option>
                                        @foreach($opsiPenjual as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                            Belum ada pesanan masuk untuk produk Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
