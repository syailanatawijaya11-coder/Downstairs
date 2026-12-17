
@extends('customer.layouts.account')

@section('title', 'My Addresses | Downstairs')
@section('heading', 'My Addresses')
@section('description', 'Kelola alamat pengiriman untuk pesanan kamu.')

@section('content')

<div class="address-page">

    <div class="address-heading">
        <div>
            <span class="section-label">DELIVERY INFORMATION</span>
            <h2>Alamat Pengiriman</h2>
            <p>Pastikan alamat pengiriman kamu selalu benar dan terbaru.</p>
        </div>

        <button type="button" class="add-address-btn" onclick="openAddressForm()">
            ＋ Tambah Alamat
        </button>
    </div>

    @if($errors->any())
        <div class="address-alert">
            <strong>Periksa kembali data kamu:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="address-list">

        @forelse($addresses as $address)

            <div class="address-card">

                <div class="address-card-top">
                    <div class="address-person">
                        <div class="address-icon">📍</div>

                        <div>
                            <h3>{{ $address->recipient_name }}</h3>
                            <p>{{ $address->phone }}</p>
                        </div>
                    </div>

                    @if($address->is_default)
                        <span class="default-badge">Alamat Utama</span>
                    @endif
                </div>

                <div class="address-detail">
                    <p>{{ $address->full_address }}</p>
                    <p>
                        {{ $address->district }},
                        {{ $address->city }},
                        {{ $address->province }}
                        {{ $address->postal_code }}
                    </p>
                </div>

                <div class="address-actions">

                    @unless($address->is_default)
                        <form action="{{ route('customer.address.default', $address->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button type="submit" class="set-default-btn">
                                Jadikan Alamat Utama
                            </button>
                        </form>
                    @endunless

                    <button
                        type="button"
                        class="edit-address-btn"
                        onclick="editAddress(
                            {{ $address->id }},
                            @js($address->recipient_name),
                            @js($address->phone),
                            @js($address->full_address),
                            @js($address->province),
                            @js($address->city),
                            @js($address->district),
                            @js($address->postal_code)
                        )">
                        ✏️ Edit
                    </button>

                    <form
                        action="{{ route('customer.address.destroy', $address->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-address-btn">
                            🗑 Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="empty-address">
                <div class="empty-icon">🏡</div>
                <h3>Belum Ada Alamat</h3>
                <p>Kamu belum menyimpan alamat pengiriman.</p>

                <button type="button" class="add-address-btn" onclick="openAddressForm()">
                    ＋ Tambah Alamat Pertama
                </button>
            </div>

        @endforelse

    </div>

</div>


{{-- MODAL FORM ALAMAT --}}
<div class="address-modal" id="addressModal">

    <div class="address-modal-content">

        <div class="modal-heading">
            <div>
                <span class="section-label">YOUR ADDRESS</span>
                <h2 id="modalTitle">Tambah Alamat</h2>
                <p>Lengkapi informasi alamat pengiriman kamu.</p>
            </div>

            <button type="button" class="close-modal" onclick="closeAddressForm()">×</button>
        </div>

        <form id="addressForm" action="{{ route('customer.address.store') }}" method="POST">
            @csrf

            <div id="methodField"></div>

            <div class="address-form-grid">

                <div class="address-form-group">
                    <label for="recipient_name">Nama Penerima</label>
                    <input
                        type="text"
                        id="recipient_name"
                        name="recipient_name"
                        placeholder="Nama penerima"
                        required>
                </div>

                <div class="address-form-group">
                    <label for="address_phone">Nomor Handphone</label>
                    <input
                        type="text"
                        id="address_phone"
                        name="phone"
                        placeholder="08xxxxxxxxxx"
                        required>
                </div>

                <div class="address-form-group full-width">
                    <label for="full_address">Alamat Lengkap</label>
                    <textarea
                        id="full_address"
                        name="full_address"
                        rows="3"
                        placeholder="Nama jalan, nomor rumah, patokan, dan lainnya"
                        required></textarea>
                </div>

                <div class="address-form-group">
                    <label for="province">Provinsi</label>
                    <select id="province" name="province" required disabled>
                        <option value="">Memuat provinsi...</option>
                    </select>
                </div>

                <div class="address-form-group">
                    <label for="city">Kota / Kabupaten</label>
                    <select id="city" name="city" required disabled>
                        <option value="">Pilih provinsi terlebih dahulu</option>
                    </select>
                </div>

                <div class="address-form-group">
                    <label for="district">Kecamatan</label>
                    <select id="district" name="district" required disabled>
                        <option value="">Pilih kota/kabupaten terlebih dahulu</option>
                    </select>
                </div>

                <div class="address-form-group">
                    <label for="postal_code">Kode Pos</label>
                    <input
                        type="text"
                        id="postal_code"
                        name="postal_code"
                        placeholder="Masukkan kode pos"
                        required>
                </div>

            </div>

            <p id="regionLoading" class="region-loading"></p>

            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeAddressForm()">
                    Batal
                </button>

                <button type="submit" class="save-address-btn" id="saveAddressBtn">
                    Simpan Alamat
                </button>
            </div>

        </form>

    </div>

</div>

@endsection


@push('styles')
<style>

.address-page,
.address-page * {
    font-family: 'Poppins', sans-serif !important;
}

.address-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.section-label {
    color: #E4568D;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.address-heading h2,
.modal-heading h2 {
    font-size: 23px;
    font-weight: 700;
    color: #392F2A;
    margin: 7px 0;
}

.address-heading p,
.modal-heading p {
    font-size: 12px;
    color: #827970;
}

.add-address-btn {
    background: #5D7B3D;
    color: white;
    border: none;
    border-radius: 11px;
    padding: 13px 18px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.add-address-btn:hover {
    background: #48632E;
    transform: translateY(-2px);
}

/* ADDRESS CARD */

.address-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.address-card {
    background: #FCE1EB;
    border: 1px solid #F2BBD0;
    border-radius: 17px;
    padding: 23px;
}

.address-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.address-person {
    display: flex;
    align-items: center;
    gap: 13px;
}

.address-icon {
    width: 45px;
    height: 45px;
    border-radius: 13px;
    background: #FFF8FB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.address-person h3 {
    font-size: 15px;
    color: #392F2A;
    font-weight: 700;
}

.address-person p {
    font-size: 12px;
    color: #827970;
    margin-top: 3px;
}

.default-badge {
    background: #FFF1B8;
    color: #80651C;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.address-detail {
    margin: 20px 0;
    padding: 15px;
    background: rgba(255,255,255,.55);
    border-radius: 11px;
    color: #655C54;
    font-size: 12px;
    line-height: 1.9;
}

.address-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.address-actions button {
    border: none;
    border-radius: 9px;
    padding: 9px 13px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.set-default-btn {
    background: #FFF1B8;
    color: #80651C;
}

.edit-address-btn {
    background: #A7C7E4;
    color: #315575;
}

.delete-address-btn {
    background: #FFE3E7;
    color: #C13D5D;
}

/* EMPTY STATE */

.empty-address {
    text-align: center;
    padding: 55px 20px;
    background: #FFF9DF;
    border: 1px dashed #F6C94D;
    border-radius: 18px;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.empty-address h3 {
    font-size: 18px;
    color: #392F2A;
    margin-bottom: 7px;
}

.empty-address p {
    color: #827970;
    font-size: 12px;
    margin-bottom: 20px;
}

/* MODAL */

.address-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(35, 30, 25, .55);
    z-index: 999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.address-modal.show {
    display: flex;
}

.address-modal-content {
    width: 100%;
    max-width: 650px;
    background: #FFFDF7;
    border-radius: 20px;
    padding: 30px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
}

.close-modal {
    border: none;
    background: #FCE1EB;
    color: #C74478;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    font-size: 23px;
    cursor: pointer;
}

.address-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.address-form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.address-form-group.full-width {
    grid-column: 1 / -1;
}

.address-form-group label {
    font-size: 12px;
    font-weight: 700;
    color: #392F2A;
}

.address-form-group input,
.address-form-group textarea,
.address-form-group select {
    width: 100%;
    border: 1px solid #EAB6CA;
    background: #FFF8FB;
    border-radius: 10px;
    padding: 12px;
    font-size: 12px;
    color: #392F2A;
    outline: none;
}

.address-form-group input:focus,
.address-form-group textarea:focus,
.address-form-group select:focus {
    border-color: #E4568D;
}

.address-form-group select {
    cursor: pointer;
}

.address-form-group select:disabled {
    background: #F0ECE8;
    color: #99918A;
    cursor: not-allowed;
}

.address-form-group textarea {
    resize: vertical;
}

.region-loading {
    color: #827970;
    font-size: 11px;
    margin-top: 12px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.modal-actions button {
    border: none;
    border-radius: 10px;
    padding: 12px 19px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.cancel-btn {
    background: #EEEAE2;
    color: #655C54;
}

.save-address-btn {
    background: #5D7B3D;
    color: white;
}

.save-address-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.address-alert {
    background: #FFF0F2;
    color: #C13D5D;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 12px;
}

.address-alert ul {
    padding-left: 20px;
    margin-top: 7px;
}

/* RESPONSIVE */

@media (max-width: 600px) {
    .address-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .address-form-grid {
        grid-template-columns: 1fr;
    }

    .address-form-group.full-width {
        grid-column: auto;
    }

    .address-modal-content {
        padding: 22px 17px;
    }

    .address-card {
        padding: 17px;
    }

    .address-card-top {
        align-items: flex-start;
        flex-direction: column;
    }
}

</style>
@endpush


@push('scripts')
<script>

const REGION_API = 'https://www.emsifa.com/api-wilayah-indonesia/v2';

const provinceSelect = document.getElementById('province');
const citySelect = document.getElementById('city');
const districtSelect = document.getElementById('district');
const regionLoading = document.getElementById('regionLoading');
const addressForm = document.getElementById('addressForm');

let provincesData = [];
let citiesData = [];
let districtsData = [];

function setOptions(select, data, placeholder) {
    select.innerHTML = '';

    const firstOption = document.createElement('option');
    firstOption.value = '';
    firstOption.textContent = placeholder;
    select.appendChild(firstOption);

    data.forEach(item => {
        const option = document.createElement('option');
        option.value = item.name;
        option.textContent = item.name;
        option.dataset.id = item.id;
        select.appendChild(option);
    });

    select.disabled = data.length === 0;
}

function normalizeName(value) {
    return String(value || '').trim().toLowerCase();
}

function findByName(data, name) {
    return data.find(item =>
        normalizeName(item.name) === normalizeName(name)
    );
}

async function fetchRegion(endpoint) {
    const response = await fetch(`${REGION_API}/${endpoint}.json`);

    if (!response.ok) {
        throw new Error('Gagal mengambil data wilayah.');
    }

    const result = await response.json();
    return result.data || [];
}

async function loadProvinces() {
    try {
        regionLoading.textContent = 'Memuat daftar provinsi...';

        provincesData = await fetchRegion('provinces');

        setOptions(
            provinceSelect,
            provincesData,
            'Pilih Provinsi'
        );

        regionLoading.textContent = '';

    } catch (error) {
        provinceSelect.innerHTML = '<option value="">Gagal memuat provinsi</option>';
        provinceSelect.disabled = true;

        regionLoading.textContent = 'Data wilayah gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
        console.error(error);
    }
}

async function loadCities(provinceId, selectedCity = '') {
    setOptions(citySelect, [], 'Memuat kota/kabupaten...');
    setOptions(districtSelect, [], 'Pilih kota/kabupaten terlebih dahulu');

    citySelect.disabled = true;
    districtSelect.disabled = true;

    if (!provinceId) {
        setOptions(citySelect, [], 'Pilih provinsi terlebih dahulu');
        return;
    }

    try {
        regionLoading.textContent = 'Memuat kota/kabupaten...';

        citiesData = await fetchRegion(`regencies/${provinceId}`);

        setOptions(citySelect, citiesData, 'Pilih Kota/Kabupaten');

        const city = findByName(citiesData, selectedCity);

        if (city) {
            citySelect.value = city.name;
            await loadDistricts(city.id);
        }

        regionLoading.textContent = '';

    } catch (error) {
        setOptions(citySelect, [], 'Gagal memuat kota/kabupaten');
        regionLoading.textContent = 'Gagal memuat data kota/kabupaten.';
        console.error(error);
    }
}

async function loadDistricts(cityId, selectedDistrict = '') {
    setOptions(districtSelect, [], 'Memuat kecamatan...');
    districtSelect.disabled = true;

    if (!cityId) {
        setOptions(districtSelect, [], 'Pilih kota/kabupaten terlebih dahulu');
        return;
    }

    try {
        regionLoading.textContent = 'Memuat kecamatan...';

        districtsData = await fetchRegion(`districts/${cityId}`);

        setOptions(districtSelect, districtsData, 'Pilih Kecamatan');

        const district = findByName(districtsData, selectedDistrict);

        if (district) {
            districtSelect.value = district.name;
        }

        regionLoading.textContent = '';

    } catch (error) {
        setOptions(districtSelect, [], 'Gagal memuat kecamatan');
        regionLoading.textContent = 'Gagal memuat data kecamatan.';
        console.error(error);
    }
}

/* PILIH PROVINSI */

provinceSelect.addEventListener('change', async function() {
    const selected = provincesData.find(item => item.name === this.value);

    await loadCities(selected ? selected.id : '');
});

/* PILIH KOTA/KABUPATEN */

citySelect.addEventListener('change', async function() {
    const selected = citiesData.find(item => item.name === this.value);

    await loadDistricts(selected ? selected.id : '');
});

/* TAMBAH ALAMAT */

function openAddressForm() {
    addressForm.reset();

    addressForm.action = "{{ route('customer.address.store') }}";

    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').textContent = 'Tambah Alamat';

    setOptions(provinceSelect, provincesData, 'Pilih Provinsi');
    setOptions(citySelect, [], 'Pilih provinsi terlebih dahulu');
    setOptions(districtSelect, [], 'Pilih kota/kabupaten terlebih dahulu');

    document.getElementById('addressModal').classList.add('show');
}

/* TUTUP MODAL */

function closeAddressForm() {
    document.getElementById('addressModal').classList.remove('show');
}

/* EDIT ALAMAT */

async function editAddress(id, name, phone, address, province, city, district, postalCode) {

    const form = document.getElementById('addressForm');

    form.reset();

    document.getElementById('addressModal').classList.add('show');
    document.getElementById('modalTitle').textContent = 'Edit Alamat';

    form.action = `/profile/address/${id}`;

    document.getElementById('methodField').innerHTML =
        '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('recipient_name').value = name;
    document.getElementById('address_phone').value = phone;
    document.getElementById('full_address').value = address;
    document.getElementById('postal_code').value = postalCode;

    try {
        regionLoading.textContent = 'Memuat data alamat...';

        const selectedProvince = findByName(provincesData, province);

        if (!selectedProvince) {
            throw new Error('Provinsi yang tersimpan tidak ditemukan.');
        }

        provinceSelect.value = selectedProvince.name;

        await loadCities(selectedProvince.id, city);

        regionLoading.textContent = '';

    } catch (error) {
        regionLoading.textContent = 'Wilayah alamat lama tidak ditemukan. Silakan pilih ulang wilayahnya.';
        console.error(error);
    }
}

/* KLIK AREA LUAR MODAL */

document.getElementById('addressModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeAddressForm();
    }
});

/* LOAD PROVINSI SAAT HALAMAN DIBUKA */

document.addEventListener('DOMContentLoaded', function() {
    loadProvinces();
});

</script>
@endpush
