@extends('customer.layouts.account')

@section('title', 'Voucher Saya | Downstairs')
@section('heading', 'Voucher Saya')
@section('description', 'Kumpulkan voucher menarik dan nikmati pengalaman belanja yang lebih hemat.')

@section('content')

<div class="voucher-page">

    {{-- HERO --}}
    <div class="voucher-hero">
        <div class="voucher-hero-content">
            <span class="voucher-eyebrow">A LITTLE GIFT FOR YOU</span>
            <h2>Shop More, Save More! 🎁</h2>
            <p>
                Gunakan voucher spesial dari Downstairs dan buat setiap
                belanja jadi lebih menyenangkan.
            </p>
        </div>

        <div class="voucher-hero-icon">
            <i class="fa-solid fa-ticket"></i>
        </div>
    </div>

    {{-- SUMMARY --}}
    <div class="voucher-summary">
        <div class="voucher-summary-card pink-summary">
            <div class="summary-icon">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div>
                <span>Total Voucher</span>
                <h3 id="totalVoucher">6</h3>
            </div>
        </div>

        <div class="voucher-summary-card yellow-summary">
            <div class="summary-icon">
                <i class="fa-solid fa-gift"></i>
            </div>
            <div>
                <span>Voucher Tersedia</span>
                <h3 id="availableVoucher">5</h3>
            </div>
        </div>
    </div>

    {{-- VOUCHER CONTENT --}}
    <div class="voucher-container">

        <div class="voucher-heading">
            <div>
                <h2>Voucher untuk Kamu</h2>
                <p>Pilih voucher yang ingin kamu gunakan saat checkout.</p>
            </div>

            <span class="voucher-count-label">Special Offers</span>
        </div>

        {{-- FILTER --}}
        <div class="voucher-tabs">
            <button class="voucher-tab active" onclick="filterVoucher('all', this)">
                Semua Voucher
            </button>

            <button class="voucher-tab" onclick="filterVoucher('discount', this)">
                Diskon
            </button>

            <button class="voucher-tab" onclick="filterVoucher('shipping', this)">
                Gratis Ongkir
            </button>
        </div>

        {{-- VOUCHER LIST --}}
        <div class="voucher-list">

            {{-- VOUCHER 1 --}}
            <div class="voucher-card" data-type="discount">
                <div class="voucher-left pink-voucher">
                    <span class="voucher-small-label">SPECIAL DISCOUNT</span>
                    <h3>20<small>%</small></h3>
                    <span class="voucher-off">OFF</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status available-status">
                        <i class="fa-solid fa-circle-check"></i> Tersedia
                    </div>

                    <h3>Diskon 20% untuk Semua Produk</h3>
                    <p>Nikmati potongan 20% untuk pembelian produk pilihan Downstairs.</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp150.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berlaku s.d. 31 Desember 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>DOWN20</strong>
                        </div>
                        <button class="copy-voucher" onclick="copyVoucher('DOWN20', this)">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            {{-- VOUCHER 2 --}}
            <div class="voucher-card" data-type="shipping">
                <div class="voucher-left green-voucher">
                    <span class="voucher-small-label">FREE SHIPPING</span>
                    <i class="fa-solid fa-truck-fast shipping-icon"></i>
                    <h3>GRATIS</h3>
                    <span class="voucher-off">ONGKIR</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status available-status">
                        <i class="fa-solid fa-circle-check"></i> Tersedia
                    </div>

                    <h3>Gratis Ongkir Spesial</h3>
                    <p>Belanja lebih nyaman tanpa perlu khawatir biaya pengiriman.</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp100.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berlaku s.d. 31 Desember 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>FREESHIP</strong>
                        </div>
                        <button class="copy-voucher" onclick="copyVoucher('FREESHIP', this)">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            {{-- VOUCHER 3 --}}
            <div class="voucher-card" data-type="discount">
                <div class="voucher-left yellow-voucher">
                    <span class="voucher-small-label">CASHBACK DEAL</span>
                    <h3>50<small>K</small></h3>
                    <span class="voucher-off">OFF</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status available-status">
                        <i class="fa-solid fa-circle-check"></i> Tersedia
                    </div>

                    <h3>Potongan Harga Rp50.000</h3>
                    <p>Dapatkan potongan langsung untuk pembelian produk favoritmu.</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp300.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berlaku s.d. 20 Desember 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>HEMAT50</strong>
                        </div>
                        <button class="copy-voucher" onclick="copyVoucher('HEMAT50', this)">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            {{-- VOUCHER 4 --}}
            <div class="voucher-card" data-type="discount">
                <div class="voucher-left blue-voucher">
                    <span class="voucher-small-label">TWIN DATE SALE</span>
                    <h3>12<small>%</small></h3>
                    <span class="voucher-off">OFF</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status available-status">
                        <i class="fa-solid fa-circle-check"></i> Tersedia
                    </div>

                    <h3>12.12 Big Sale</h3>
                    <p>Rayakan promo tanggal kembar dengan diskon spesial dari Downstairs!</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp120.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berlaku 12 Desember 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>TWIN12</strong>
                        </div>
                        <button class="copy-voucher" onclick="copyVoucher('TWIN12', this)">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            {{-- VOUCHER 5 --}}
            <div class="voucher-card" data-type="shipping">
                <div class="voucher-left green-voucher">
                    <span class="voucher-small-label">SHIPPING DEAL</span>
                    <i class="fa-solid fa-truck-fast shipping-icon"></i>
                    <h3>GRATIS</h3>
                    <span class="voucher-off">ONGKIR</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status available-status">
                        <i class="fa-solid fa-circle-check"></i> Tersedia
                    </div>

                    <h3>Free Shipping Weekend</h3>
                    <p>Voucher gratis ongkir untuk menemani belanja akhir pekanmu.</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp200.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berlaku s.d. 31 Desember 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>WEEKEND</strong>
                        </div>
                        <button class="copy-voucher" onclick="copyVoucher('WEEKEND', this)">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            {{-- VOUCHER EXPIRED --}}
            <div class="voucher-card expired-voucher" data-type="discount">
                <div class="voucher-left expired-left">
                    <span class="voucher-small-label">SPECIAL OFFER</span>
                    <h3>10<small>%</small></h3>
                    <span class="voucher-off">OFF</span>
                </div>

                <div class="voucher-right">
                    <div class="voucher-status expired-status">
                        <i class="fa-solid fa-circle-xmark"></i> Kedaluwarsa
                    </div>

                    <h3>Diskon Spesial 10%</h3>
                    <p>Voucher diskon untuk pembelian produk pilihan Downstairs.</p>

                    <div class="voucher-requirement">
                        <span><i class="fa-solid fa-cart-shopping"></i> Min. belanja Rp100.000</span>
                        <span><i class="fa-regular fa-calendar"></i> Berakhir 30 November 2026</span>
                    </div>

                    <div class="voucher-code-row">
                        <div class="voucher-code">
                            <span>Kode:</span>
                            <strong>WELCOME10</strong>
                        </div>
                        <button class="copy-voucher expired-copy" disabled>
                            Kedaluwarsa
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <div class="voucher-empty" id="voucherEmpty" style="display:none;">
            <i class="fa-solid fa-ticket"></i>
            <h3>Voucher Tidak Ditemukan</h3>
            <p>Belum ada voucher dalam kategori ini.</p>
        </div>

    </div>

    <div class="voucher-note">
        <i class="fa-solid fa-circle-info"></i>
        <p>
            <strong>Informasi:</strong> Voucher pada halaman ini merupakan
            contoh tampilan. Penggunaan voucher belum terhubung dengan
            sistem checkout Downstairs.
        </p>
    </div>

</div>

@endsection

@push('styles')
<style>
.voucher-page {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.voucher-hero {
    background: linear-gradient(115deg, #F6C94D, #FFF1B8);
    border-radius: 22px;
    padding: 36px 40px;
    min-height: 180px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
}

.voucher-hero-content {
    max-width: 600px;
}

.voucher-eyebrow {
    color: #80651C;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.voucher-hero h2 {
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    color: #392F2A;
    margin: 10px 0;
}

.voucher-hero p {
    font-size: 13px;
    color: #665536;
    line-height: 1.7;
    margin: 0;
}

.voucher-hero-icon {
    width: 115px;
    height: 115px;
    border-radius: 30px;
    background: rgba(255,255,255,.55);
    display: flex;
    align-items: center;
    justify-content: center;
    transform: rotate(-12deg);
    margin-right: 20px;
}

.voucher-hero-icon i {
    font-size: 65px;
    color: #5D7B3D;
}

.voucher-summary {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.voucher-summary-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 21px;
    border-radius: 17px;
}

.pink-summary {
    background: #FCE1EB;
}

.yellow-summary {
    background: #FFF1B8;
}

.summary-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(255,255,255,.7);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #5D7B3D;
}

.voucher-summary-card span {
    color: #74635B;
    font-size: 12px;
    font-weight: 600;
}

.voucher-summary-card h3 {
    color: #392F2A;
    font-size: 25px;
    margin: 4px 0 0;
}

.voucher-container {
    background: #fff;
    border: 1px solid #EEEAE2;
    border-radius: 20px;
    padding: 28px;
}

.voucher-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 23px;
}

.voucher-heading h2 {
    font-size: 21px;
    color: #392F2A;
    margin: 0 0 6px;
}

.voucher-heading p {
    color: #827970;
    font-size: 13px;
    margin: 0;
}

.voucher-count-label {
    padding: 9px 15px;
    border-radius: 30px;
    background: #EAF1E4;
    color: #5D7B3D;
    font-size: 11px;
    font-weight: 800;
}

.voucher-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 1px solid #EEEAE2;
    padding-bottom: 19px;
    margin-bottom: 24px;
}

.voucher-tab {
    border: 1px solid #EAE6DF;
    background: #fff;
    color: #756B64;
    padding: 10px 17px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.voucher-tab:hover,
.voucher-tab.active {
    background: #5D7B3D;
    color: #fff;
    border-color: #5D7B3D;
}

.voucher-list {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.voucher-card {
    display: grid;
    grid-template-columns: 175px minmax(0, 1fr);
    border: 1px solid #EEEAE2;
    border-radius: 16px;
    overflow: hidden;
    min-height: 195px;
    transition: .2s;
}

.voucher-card:hover {
    box-shadow: 0 7px 20px rgba(57,47,42,.06);
    transform: translateY(-2px);
}

.voucher-left {
    position: relative;
    padding: 22px 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.voucher-left::after,
.voucher-left::before {
    content: "";
    position: absolute;
    right: -11px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #fff;
    z-index: 2;
}

.voucher-left::before {
    top: -11px;
}

.voucher-left::after {
    bottom: -11px;
}

.pink-voucher {
    background: #FCE1EB;
    color: #C83F76;
}

.green-voucher {
    background: #E8F0E1;
    color: #5D7B3D;
}

.yellow-voucher {
    background: #FFF1B8;
    color: #967018;
}

.blue-voucher {
    background: #E5F0F9;
    color: #477CA5;
}

.voucher-small-label {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.voucher-left h3 {
    font-size: 48px;
    font-weight: 800;
    line-height: 1;
    margin: 9px 0 0;
}

.voucher-left h3 small {
    font-size: 24px;
}

.voucher-off {
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-top: 5px;
}

.shipping-icon {
    font-size: 35px;
    margin: 10px 0 4px;
}

.green-voucher h3 {
    font-size: 21px;
}

.green-voucher .voucher-off {
    font-size: 12px;
}

.voucher-right {
    padding: 20px 23px;
    min-width: 0;
}

.voucher-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 8px;
}

.available-status {
    color: #5D7B3D;
}

.expired-status {
    color: #A29A92;
}

.voucher-right h3 {
    font-size: 15px;
    color: #392F2A;
    margin: 0 0 7px;
}

.voucher-right p {
    color: #827970;
    font-size: 11px;
    line-height: 1.7;
    margin: 0 0 12px;
}

.voucher-requirement {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 13px;
}

.voucher-requirement span {
    font-size: 10px;
    color: #827970;
}

.voucher-requirement i {
    width: 16px;
    color: #5D7B3D;
}

.voucher-code-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px dashed #E5DED5;
}

.voucher-code {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: #827970;
}

.voucher-code strong {
    color: #392F2A;
    letter-spacing: 1px;
    font-size: 12px;
}

.copy-voucher {
    border: 1px dashed #5D7B3D;
    background: #F4F8F0;
    color: #5D7B3D;
    padding: 8px 13px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    white-space: nowrap;
    transition: .2s;
}

.copy-voucher:hover {
    background: #5D7B3D;
    color: #fff;
}

.expired-voucher {
    opacity: .65;
    filter: grayscale(.7);
}

.expired-left {
    background: #EAE7E2;
    color: #827970;
}

.expired-copy {
    background: #EEEAE2;
    border-color: #D8D1C8;
    color: #827970;
    cursor: not-allowed;
}

.voucher-empty {
    text-align: center;
    padding: 55px 20px;
    color: #827970;
}

.voucher-empty > i {
    font-size: 45px;
    color: #E4568D;
    margin-bottom: 15px;
}

.voucher-empty h3 {
    color: #392F2A;
    margin: 0 0 8px;
}

.voucher-empty p {
    font-size: 13px;
}

.voucher-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 17px 20px;
    background: #E5F0F9;
    border-radius: 13px;
    color: #477CA5;
}

.voucher-note i {
    margin-top: 3px;
}

.voucher-note p {
    font-size: 11px;
    line-height: 1.7;
    margin: 0;
}

@media(max-width: 700px) {
    .voucher-hero {
        padding: 27px 22px;
    }

    .voucher-hero h2 {
        font-size: 23px;
    }

    .voucher-hero-icon {
        width: 75px;
        height: 75px;
        margin-right: 0;
    }

    .voucher-hero-icon i {
        font-size: 40px;
    }

    .voucher-summary {
        grid-template-columns: 1fr;
    }

    .voucher-container {
        padding: 19px;
    }

    .voucher-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .voucher-card {
        grid-template-columns: 115px minmax(0, 1fr);
    }

    .voucher-left h3 {
        font-size: 36px;
    }

    .voucher-left h3 small {
        font-size: 18px;
    }

    .voucher-right {
        padding: 15px;
    }
}

@media(max-width: 480px) {
    .voucher-hero-icon {
        display: none;
    }

    .voucher-card {
        grid-template-columns: 1fr;
    }

    .voucher-left {
        min-height: 125px;
    }

    .voucher-left::after,
    .voucher-left::before {
        display: none;
    }

    .voucher-code-row {
        align-items: flex-start;
        flex-direction: column;
    }

    .copy-voucher {
        width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
function filterVoucher(type, button) {
    document.querySelectorAll('.voucher-tab').forEach(tab => {
        tab.classList.remove('active');
    });

    button.classList.add('active');

    let visible = 0;

    document.querySelectorAll('.voucher-card').forEach(card => {
        const match = type === 'all' || card.dataset.type === type;

        card.style.display = match ? 'grid' : 'none';

        if (match) visible++;
    });

    document.getElementById('voucherEmpty').style.display =
        visible === 0 ? 'block' : 'none';
}

function copyVoucher(code, button) {
    const originalText = button.textContent;

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code).then(() => {
            button.textContent = 'Tersalin ✓';

            setTimeout(() => {
                button.textContent = originalText;
            }, 1800);
        }).catch(() => {
            fallbackCopy(code, button, originalText);
        });
    } else {
        fallbackCopy(code, button, originalText);
    }
}

function fallbackCopy(code, button, originalText) {
    const input = document.createElement('textarea');
    input.value = code;
    input.style.position = 'fixed';
    input.style.opacity = '0';

    document.body.appendChild(input);
    input.select();

    try {
        document.execCommand('copy');
        button.textContent = 'Tersalin ✓';
    } catch (error) {
        button.textContent = 'Gagal menyalin';
    }

    document.body.removeChild(input);

    setTimeout(() => {
        button.textContent = originalText;
    }, 1800);
}
</script>
@endpush