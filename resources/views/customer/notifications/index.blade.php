@extends('customer.layouts.account')

@section('title', 'Notifications | Downstairs')
@section('heading', 'Notifications')
@section('description', 'Jangan lewatkan informasi terbaru, promo, dan penawaran menarik dari Downstairs.')

@section('content')

<div class="notification-page">

    {{-- NOTIFICATION HERO --}}
    <div class="notification-hero">
        <div class="hero-content">
            <span class="hero-label">STAY UPDATED WITH US</span>
            <h2>Something Good is Waiting for You! 💗</h2>
            <p>
                Temukan produk terbaru, diskon spesial, dan promo menarik
                yang sudah disiapkan untuk kamu.
            </p>
        </div>

        <div class="hero-decoration">
            <i class="fa-solid fa-bell"></i>
            <span class="decoration-circle circle-one"></span>
            <span class="decoration-circle circle-two"></span>
        </div>
    </div>

    {{-- NOTIFICATION SUMMARY --}}
    <div class="notification-summary">

        <div class="summary-card summary-pink">
            <div class="summary-icon">
                <i class="fa-regular fa-bell"></i>
            </div>
            <div>
                <span>Total Notifikasi</span>
                <h3 id="totalNotifications">6</h3>
            </div>
        </div>

        <div class="summary-card summary-yellow">
            <div class="summary-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
                <span>Belum Dibaca</span>
                <h3 id="unreadNotifications">3</h3>
            </div>
        </div>

    </div>

    {{-- NOTIFICATION HEADER --}}
    <div class="notification-container">

        <div class="notification-top">
            <div>
                <h2>Notifikasi Kamu</h2>
                <p>Informasi terbaru khusus untuk kamu.</p>
            </div>

            <button type="button" class="mark-all-button" onclick="markAllRead()">
                <i class="fa-solid fa-check-double"></i>
                Tandai Semua Dibaca
            </button>
        </div>

        {{-- FILTER --}}
        <div class="notification-filters">
            <button class="filter-button active" data-filter="all" onclick="filterNotifications('all', this)">
                Semua
            </button>

            <button class="filter-button" data-filter="new" onclick="filterNotifications('new', this)">
                Produk Baru
            </button>

            <button class="filter-button" data-filter="discount" onclick="filterNotifications('discount', this)">
                Diskon
            </button>

            <button class="filter-button" data-filter="flashsale" onclick="filterNotifications('flashsale', this)">
                Flash Sale
            </button>

            <button class="filter-button" data-filter="twin" onclick="filterNotifications('twin', this)">
                Tanggal Kembar
            </button>
        </div>

        {{-- TODAY --}}
        <div class="notification-date-group">
            <h3>Hari Ini</h3>

            <div class="notification-list">

                {{-- PRODUK BARU --}}
                <div class="notification-card unread" data-category="new">
                    <div class="notification-icon icon-pink">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>New Arrival! Produk Baru Hadir ✨</h4>
                            <span class="unread-dot"></span>
                        </div>

                        <p>
                            Ada koleksi home & living terbaru yang siap
                            mempercantik rumahmu. Yuk, lihat koleksi terbarunya!
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> Hari ini</span>
                            <span class="category-tag tag-pink">Produk Baru</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Lihat Produk <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

                {{-- DISKON --}}
                <div class="notification-card unread" data-category="discount">
                    <div class="notification-icon icon-yellow">
                        <i class="fa-solid fa-tags"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>Special Discount! 🛍️</h4>
                            <span class="unread-dot"></span>
                        </div>

                        <p>
                            Ada penawaran diskon spesial untuk produk pilihan.
                            Saatnya mendapatkan barang favorit dengan harga lebih hemat!
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> Hari ini</span>
                            <span class="category-tag tag-yellow">Diskon</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Belanja Sekarang <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

                {{-- FLASH SALE --}}
                <div class="notification-card unread" data-category="flashsale">
                    <div class="notification-icon icon-blue">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>Flash Sale is Coming! ⚡</h4>
                            <span class="unread-dot"></span>
                        </div>

                        <p>
                            Jangan sampai ketinggalan! Ada penawaran Flash Sale
                            dengan waktu terbatas. Siapkan keranjang belanjamu!
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> Hari ini</span>
                            <span class="category-tag tag-blue">Flash Sale</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Cek Penawaran <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

            </div>
        </div>

        {{-- PREVIOUS NOTIFICATIONS --}}
        <div class="notification-date-group">
            <h3>Notifikasi Sebelumnya</h3>

            <div class="notification-list">

                {{-- TANGGAL KEMBAR --}}
                <div class="notification-card" data-category="twin">
                    <div class="notification-icon icon-pink">
                        <i class="fa-solid fa-calendar-heart"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>12.12 Big Sale is Here! 🎉</h4>
                        </div>

                        <p>
                            Rayakan tanggal kembar bersama Downstairs!
                            Jangan lewatkan berbagai penawaran menarik di momen spesial ini.
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> 12 Desember</span>
                            <span class="category-tag tag-pink">Tanggal Kembar</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Lihat Promo <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

                {{-- DISKON --}}
                <div class="notification-card" data-category="discount">
                    <div class="notification-icon icon-yellow">
                        <i class="fa-solid fa-percent"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>Weekend Shopping Deals 💛</h4>
                        </div>

                        <p>
                            Akhir pekan makin menyenangkan dengan berbagai
                            penawaran menarik untuk pilihan produk home & living.
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> 8 Desember</span>
                            <span class="category-tag tag-yellow">Diskon</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Lihat Produk <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

                {{-- FLASH SALE --}}
                <div class="notification-card" data-category="flashsale">
                    <div class="notification-icon icon-blue">
                        <i class="fa-solid fa-stopwatch"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title-row">
                            <h4>Limited Time Flash Sale! ⏰</h4>
                        </div>

                        <p>
                            Kesempatan mendapatkan produk pilihan dengan
                            harga spesial dalam waktu terbatas.
                        </p>

                        <div class="notification-meta">
                            <span><i class="fa-regular fa-clock"></i> 5 Desember</span>
                            <span class="category-tag tag-blue">Flash Sale</span>
                        </div>

                        <a href="{{ route('home') }}" class="notification-link">
                            Belanja Sekarang <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <button class="read-button" onclick="markRead(this)" title="Tandai sudah dibaca">
                        <i class="fa-regular fa-envelope-open"></i>
                    </button>
                </div>

            </div>
        </div>

        <div class="notification-empty" id="notificationEmpty" style="display:none;">
            <i class="fa-regular fa-bell-slash"></i>
            <h3>Tidak Ada Notifikasi</h3>
            <p>Belum ada notifikasi dalam kategori ini.</p>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
.notification-page {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.notification-hero {
    background: linear-gradient(115deg, #F29BB9, #FCE1EB);
    border-radius: 22px;
    padding: 35px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    overflow: hidden;
    position: relative;
    min-height: 185px;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 620px;
}

.hero-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #8C365A;
}

.hero-content h2 {
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    color: #392F2A;
    margin: 10px 0;
}

.hero-content p {
    font-size: 13px;
    color: #59433F;
    line-height: 1.7;
    margin: 0;
}

.hero-decoration {
    width: 125px;
    height: 125px;
    border-radius: 50%;
    background: #F6C94D;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin-right: 25px;
    flex-shrink: 0;
}

.hero-decoration i {
    font-size: 53px;
    color: #5D7B3D;
    z-index: 2;
}

.decoration-circle {
    position: absolute;
    border: 2px solid rgba(255,255,255,.65);
    border-radius: 50%;
}

.circle-one {
    width: 155px;
    height: 155px;
}

.circle-two {
    width: 185px;
    height: 185px;
}

.notification-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 22px;
    border-radius: 17px;
}

.summary-pink {
    background: #FCE1EB;
}

.summary-yellow {
    background: #FFF1B8;
}

.summary-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.7);
    font-size: 20px;
    color: #5D7B3D;
}

.summary-card span {
    color: #74635B;
    font-size: 12px;
    font-weight: 600;
}

.summary-card h3 {
    margin: 4px 0 0;
    font-size: 25px;
    color: #392F2A;
}

.notification-container {
    background: #fff;
    border: 1px solid #EEEAE2;
    border-radius: 20px;
    padding: 28px;
}

.notification-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.notification-top h2 {
    font-size: 21px;
    color: #392F2A;
    margin: 0 0 6px;
}

.notification-top p {
    color: #827970;
    font-size: 13px;
    margin: 0;
}

.mark-all-button {
    border: 1px solid #DCE5D3;
    background: #F4F8F0;
    color: #5D7B3D;
    border-radius: 10px;
    padding: 11px 15px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.mark-all-button:hover {
    background: #5D7B3D;
    color: #fff;
}

.notification-filters {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 1px solid #EEEAE2;
    padding-bottom: 20px;
    margin-bottom: 25px;
}

.filter-button {
    border: 1px solid #EAE6DF;
    background: #fff;
    color: #756B64;
    border-radius: 30px;
    padding: 10px 17px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.filter-button:hover,
.filter-button.active {
    background: #5D7B3D;
    color: #fff;
    border-color: #5D7B3D;
}

.notification-date-group {
    margin-bottom: 30px;
}

.notification-date-group h3 {
    font-size: 14px;
    color: #392F2A;
    margin: 0 0 15px;
    font-weight: 800;
}

.notification-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.notification-card {
    display: flex;
    align-items: flex-start;
    gap: 17px;
    padding: 20px;
    border: 1px solid #EEEAE2;
    border-radius: 15px;
    background: #fff;
    transition: .2s;
}

.notification-card:hover {
    border-color: #D8E3CE;
    transform: translateY(-2px);
    box-shadow: 0 7px 20px rgba(57,47,42,.05);
}

.notification-card.unread {
    background: #FFFCFD;
    border-left: 4px solid #E4568D;
}

.notification-icon {
    width: 49px;
    height: 49px;
    min-width: 49px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.icon-pink {
    background: #FCE1EB;
    color: #E4568D;
}

.icon-yellow {
    background: #FFF1B8;
    color: #A87916;
}

.icon-blue {
    background: #E5F0F9;
    color: #5485AE;
}

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-title-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.notification-title-row h4 {
    color: #392F2A;
    font-size: 14px;
    margin: 2px 0 8px;
}

.unread-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #E4568D;
    flex-shrink: 0;
}

.notification-content p {
    font-size: 12px;
    color: #827970;
    line-height: 1.8;
    margin: 0 0 12px;
}

.notification-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}

.notification-meta > span:first-child {
    font-size: 11px;
    color: #938981;
}

.notification-meta i {
    margin-right: 4px;
}

.category-tag {
    font-size: 10px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 20px;
}

.tag-pink {
    background: #FCE1EB;
    color: #C83F76;
}

.tag-yellow {
    background: #FFF1B8;
    color: #967018;
}

.tag-blue {
    background: #E5F0F9;
    color: #477CA5;
}

.notification-link {
    text-decoration: none;
    color: #5D7B3D;
    font-size: 11px;
    font-weight: 800;
}

.notification-link i {
    margin-left: 4px;
    transition: .2s;
}

.notification-link:hover i {
    margin-left: 8px;
}

.read-button {
    border: none;
    background: #F5F4F0;
    color: #827970;
    border-radius: 9px;
    width: 35px;
    height: 35px;
    cursor: pointer;
    flex-shrink: 0;
    transition: .2s;
}

.read-button:hover {
    background: #FCE1EB;
    color: #E4568D;
}

.notification-card:not(.unread) .unread-dot {
    display: none;
}

.notification-empty {
    text-align: center;
    padding: 50px 20px;
    color: #827970;
}

.notification-empty > i {
    font-size: 45px;
    color: #E4568D;
    margin-bottom: 15px;
}

.notification-empty h3 {
    color: #392F2A;
    margin: 0 0 8px;
}

.notification-empty p {
    font-size: 13px;
}

@media(max-width: 700px) {
    .notification-hero {
        padding: 27px 22px;
    }

    .hero-content h2 {
        font-size: 22px;
    }

    .hero-decoration {
        width: 75px;
        height: 75px;
        margin-right: 5px;
    }

    .hero-decoration i {
        font-size: 32px;
    }

    .circle-one {
        width: 95px;
        height: 95px;
    }

    .circle-two {
        width: 115px;
        height: 115px;
    }

    .notification-summary {
        grid-template-columns: 1fr;
    }

    .notification-container {
        padding: 19px;
    }

    .notification-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-card {
        gap: 11px;
        padding: 15px;
    }

    .notification-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        font-size: 16px;
    }
}

@media(max-width: 430px) {
    .hero-decoration {
        display: none;
    }

    .notification-card {
        flex-wrap: wrap;
    }

    .notification-content {
        width: calc(100% - 55px);
    }

    .read-button {
        margin-left: auto;
    }
}
</style>
@endpush

@push('scripts')
<script>
function updateNotificationCount() {
    const cards = document.querySelectorAll('.notification-card');
    const unread = document.querySelectorAll('.notification-card.unread');

    document.getElementById('totalNotifications').textContent = cards.length;
    document.getElementById('unreadNotifications').textContent = unread.length;
}

function markRead(button) {
    const card = button.closest('.notification-card');

    card.classList.remove('unread');

    const dot = card.querySelector('.unread-dot');
    if (dot) {
        dot.remove();
    }

    updateNotificationCount();
}

function markAllRead() {
    document.querySelectorAll('.notification-card').forEach(card => {
        card.classList.remove('unread');

        const dot = card.querySelector('.unread-dot');
        if (dot) {
            dot.remove();
        }
    });

    updateNotificationCount();
}

function filterNotifications(category, button) {
    document.querySelectorAll('.filter-button').forEach(item => {
        item.classList.remove('active');
    });

    button.classList.add('active');

    const cards = document.querySelectorAll('.notification-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const match = category === 'all' || card.dataset.category === category;

        card.style.display = match ? 'flex' : 'none';

        if (match) {
            visibleCount++;
        }
    });

    document.querySelectorAll('.notification-date-group').forEach(group => {
        const visibleCards = group.querySelectorAll(
            '.notification-card:not([style*="display: none"])'
        );

        group.style.display = visibleCards.length ? 'block' : 'none';
    });

    document.getElementById('notificationEmpty').style.display =
        visibleCount === 0 ? 'block' : 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    updateNotificationCount();
});
</script>
@endpush