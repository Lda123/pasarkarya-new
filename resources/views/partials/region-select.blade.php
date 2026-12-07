
{{-- resources/views/partials/region-select.blade.php --}}

<div class="mb-3">
    <label for="kota_kabupaten" class="form-label fw-semibold">
        Kota/Kabupaten <span class="text-danger">*</span>
    </label>

    <select name="kota_kabupaten" id="kota_kabupaten" class="form-select" required>
        <option value="">-- Memuat Kota/Kabupaten --</option>
    </select>
</div>

<div class="mb-3">
    <label for="kecamatan" class="form-label fw-semibold">
        Kecamatan <span class="text-danger">*</span>
    </label>

    <select name="kecamatan" id="kecamatan" class="form-select" required disabled>
        <option value="">-- Pilih Kecamatan --</option>
    </select>
</div>

<div class="mb-4">
    <label for="desa_kelurahan" class="form-label fw-semibold">
        Desa/Kelurahan <span class="text-danger">*</span>
    </label>

    <select name="desa_kelurahan" id="desa_kelurahan" class="form-select" required disabled>
        <option value="">-- Pilih Desa/Kelurahan --</option>
    </select>
</div>

<div id="regionError" class="alert alert-danger d-none" role="alert"></div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const kotaSelect = document.getElementById('kota_kabupaten');
    const kecamatanSelect = document.getElementById('kecamatan');
    const desaSelect = document.getElementById('desa_kelurahan');
    const errorBox = document.getElementById('regionError');
    const regionUrls = {
        kota: @json(route('regions.kota')),
        kecamatan: @json(route('regions.kecamatan')),
        desa: @json(route('regions.desa'))
    };

    // Nilai profil yang tersimpan
    const oldKota = "{{ old('kota_kabupaten', isset($user) ? $user->kota_kabupaten : '') }}";
    const oldKecamatan = "{{ old('kecamatan', isset($user) ? $user->kecamatan : '') }}";
    const oldDesa = "{{ old('desa_kelurahan', isset($user) ? $user->desa_kelurahan : '') }}";

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = '';
        select.add(new Option(placeholder, ''));
    }

    async function fetchData(url) {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const data = await response.json();

        if (!Array.isArray(data)) {
            throw new Error('Format data API tidak valid');
        }

        return data;
    }

    // MEMUAT KOTA
    async function loadKota() {
        resetSelect(kotaSelect, '-- Pilih Kota/Kabupaten --');

        try {
            const data = await fetchData(regionUrls.kota);

            data.forEach(function (kota) {
                kotaSelect.add(new Option(kota, kota));
            });

            kotaSelect.disabled = false;

            if (oldKota) {
                kotaSelect.value = oldKota;

                if (kotaSelect.value) {
                    await loadKecamatan(oldKota, oldKecamatan, oldDesa);
                }
            }

            if (data.length === 0) {
                showError('Data Kota/Kabupaten tidak ditemukan.');
            }

        } catch (error) {
            console.error('Kota gagal dimuat:', error);
            resetSelect(kotaSelect, '-- Kota gagal dimuat --');
            kotaSelect.disabled = true;
            showError('Gagal memuat data Kota/Kabupaten.');
        }
    }

    // MEMUAT KECAMATAN
    async function loadKecamatan(kota, selectedKecamatan, selectedDesa) {
        resetSelect(kecamatanSelect, '-- Memuat Kecamatan --');
        resetSelect(desaSelect, '-- Pilih Desa/Kelurahan --');

        kecamatanSelect.disabled = true;
        desaSelect.disabled = true;

        try {
            const url = regionUrls.kecamatan + '?kota=' + encodeURIComponent(kota);
            const data = await fetchData(url);

            resetSelect(kecamatanSelect, '-- Pilih Kecamatan --');

            data.forEach(function (kecamatan) {
                kecamatanSelect.add(new Option(kecamatan, kecamatan));
            });

            kecamatanSelect.disabled = false;

            if (selectedKecamatan) {
                kecamatanSelect.value = selectedKecamatan;

                if (kecamatanSelect.value) {
                    await loadDesa(kota, selectedKecamatan, selectedDesa);
                }
            }

            if (data.length === 0) {
                showError('Data Kecamatan tidak ditemukan.');
            }

        } catch (error) {
            console.error('Kecamatan gagal dimuat:', error);
            resetSelect(kecamatanSelect, '-- Kecamatan gagal dimuat --');
            kecamatanSelect.disabled = true;
            showError('Gagal memuat data Kecamatan.');
        }
    }

    // MEMUAT DESA
    async function loadDesa(kota, kecamatan, selectedDesa) {
        resetSelect(desaSelect, '-- Memuat Desa/Kelurahan --');
        desaSelect.disabled = true;

        try {
            const url = regionUrls.desa + '?kota=' +
                encodeURIComponent(kota) +
                '&kecamatan=' +
                encodeURIComponent(kecamatan);

            const data = await fetchData(url);

            resetSelect(desaSelect, '-- Pilih Desa/Kelurahan --');

            data.forEach(function (desa) {
                desaSelect.add(new Option(desa, desa));
            });

            desaSelect.disabled = false;

            if (selectedDesa) {
                desaSelect.value = selectedDesa;
            }

            if (data.length === 0) {
                showError('Data Desa/Kelurahan tidak ditemukan.');
            }

        } catch (error) {
            console.error('Desa gagal dimuat:', error);
            resetSelect(desaSelect, '-- Desa gagal dimuat --');
            desaSelect.disabled = true;
            showError('Gagal memuat data Desa/Kelurahan.');
        }
    }

    // EVENT KOTA
    kotaSelect.addEventListener('change', async function () {
        clearError();

        resetSelect(kecamatanSelect, '-- Pilih Kecamatan --');
        resetSelect(desaSelect, '-- Pilih Desa/Kelurahan --');

        kecamatanSelect.disabled = true;
        desaSelect.disabled = true;

        if (this.value) {
            await loadKecamatan(this.value, '', '');
        }
    });

    // EVENT KECAMATAN
    kecamatanSelect.addEventListener('change', async function () {
        clearError();

        resetSelect(desaSelect, '-- Pilih Desa/Kelurahan --');
        desaSelect.disabled = true;

        if (this.value && kotaSelect.value) {
            await loadDesa(kotaSelect.value, this.value, '');
        }
    });

    // JALANKAN
    await loadKota();

});
</script>
@endpush
