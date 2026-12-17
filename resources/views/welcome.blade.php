
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Downstairs - Home & Living</title>

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <style>
            :root {
    --green: #5D7B3D;
    --pink: #E4568D;
    --blue: #A7C7E4;
    --soft-pink: #F29BB9;
    --yellow: #F6C94D;
    --brown: #293321;
    --dark: #293321;
    --white: #FFFFFF;
    --cream: #FFF9EF;
}

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: 'Poppins', sans-serif;
                background: var(--cream);
                color: var(--brown);
            }

            a {
                text-decoration: none;
                color: inherit;
            }

            button, input {
                font-family: inherit;
            }

            /* =========================
            HEADER
            ========================= */

            .header {
                background: var(--green);
                padding: 15px 6% 0;
                position: sticky;
                top: 0;
                z-index: 100;
                box-shadow: 0 4px 15px rgba(68, 34, 21, .12);
            }

            .top-header {
                display: grid;
                grid-template-columns: 210px 1fr auto;
                align-items: center;
                gap: 25px;
            }

            .logo {
                display: flex;
                align-items: center;
                gap: 9px;
                color: var(--white);
            }

            .logo img {
                width: 55px;
                height: 55px;
                object-fit: contain;
            }

            .logo span {
                font-size: 25px;
                font-weight: 800;
                letter-spacing: -1px;
                color: var(--white);
            }

            .search-box {
                height: 45px;
                background: var(--white);
                border-radius: 30px;
                display: flex;
                align-items: center;
                padding: 0 18px;
                gap: 12px;
            }

            .search-box i {
                color: var(--pink);
            }

            .search-box input {
                width: 100%;
                border: none;
                outline: none;
                background: transparent;
                color: var(--brown);
                font-size: 12px;
            }

            .search-box input::placeholder {
                color: #9B8179;
            }

            .header-actions {
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .cart-link {
                position: relative;
                font-size: 20px;
                color: var(--white);
                margin-right: 8px;
            }

            .cart-count {
                position: absolute;
                top: -9px;
                right: -10px;
                width: 17px;
                height: 17px;
                display: grid;
                place-items: center;
                background: var(--yellow);
                color: var(--brown);
                border-radius: 50%;
                font-size: 9px;
                font-weight: 700;
            }

            .btn {
                padding: 10px 19px;
                border-radius: 25px;
                font-size: 11px;
                font-weight: 700;
                border: none;
                cursor: pointer;
                transition: .2s;
            }

            .btn:hover {
                transform: translateY(-2px);
            }

            .btn-login {
                background: transparent;
                border: 1px solid var(--white);
                color: var(--white);
            }

            .btn-register {
                background: var(--yellow);
                color: var(--brown);
            }

            .welcome-user {
                font-size: 11px;
                font-weight: 600;
                color: var(--white);
                white-space: nowrap;
            }

            /* =========================
            FAVORIT & PROFILE MENU
            ========================= */

            .favorite-link {
                display: flex;
                align-items: center;
                gap: 7px;
                color: var(--white);
                font-size: 12px;
                font-weight: 600;
                white-space: nowrap;
                transition: .2s;
            }

            .favorite-link:hover {
                color: var(--yellow);
            }

            .favorite-link i {
                font-size: 19px;
            }

            .profile-dropdown {
                position: relative;
            }

            .profile-dropdown details {
                position: relative;
            }

            .profile-dropdown summary {
                list-style: none;
            }

            .profile-dropdown summary::-webkit-details-marker {
                display: none;
            }

            .profile-trigger {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 5px 10px 5px 5px;
                border: 1px solid rgba(255,255,255,.4);
                border-radius: 30px;
                background: transparent;
                color: var(--white);
                cursor: pointer;
                font-family: inherit;
            }

            .profile-trigger:hover {
                background: rgba(255,255,255,.12);
            }

            .profile-avatar {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                overflow: hidden;
                background: var(--yellow);
                color: var(--brown);
                display: grid;
                place-items: center;
                font-size: 17px;
            }

            .profile-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .profile-trigger span {
                font-size: 11px;
                font-weight: 600;
                max-width: 100px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .profile-menu {
                display: none;
                position: absolute;
                top: calc(100% + 12px);
                right: 0;
                width: 220px;
                padding: 10px;
                border-radius: 13px;
                background: var(--white);
                box-shadow: 0 8px 25px rgba(0,0,0,.18);
                z-index: 9999;
            }

            .profile-dropdown details[open] .profile-menu {
                display: block;
            }

            .profile-menu-header {
                padding: 10px;
                border-bottom: 1px solid #eee;
                margin-bottom: 7px;
            }

            .profile-menu-header strong {
                display: block;
                font-size: 12px;
                color: var(--brown);
            }

            .profile-menu-header small {
                display: block;
                font-size: 10px;
                color: #88766D;
                margin-top: 4px;
            }

            .profile-menu a,
            .profile-menu button {
                display: flex;
                align-items: center;
                gap: 10px;
                width: 100%;
                padding: 11px 10px;
                border: none;
                border-radius: 8px;
                background: transparent;
                color: var(--brown);
                font-family: inherit;
                font-size: 11px;
                text-align: left;
                cursor: pointer;
            }

            .profile-menu a:hover,
            .profile-menu button:hover {
                background: #F7F5EC;
            }

            .profile-menu .logout-button {
                color: #D94B4B;
            }

            /* =========================
            MAIN NAVIGATION
            ========================= */
.main-navigation {
    display: grid;
    grid-template-columns: 220px minmax(0, 1fr) 180px;
    align-items: center;
    gap: 20px;
    padding: 10px 0 14px;
    margin-top: 2px;
    width: 100%;
    border: none;
}

            .nav-seller {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .nav-categories {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                white-space: nowrap;
            }

            .nav-categories > a,
            .nav-dropdown-trigger {
                color: var(--white);
                font-size: 11px;
                font-weight: 500;
                transition: .25s;
            }

            .nav-categories > a:hover,
            .nav-dropdown-trigger:hover {
                color: var(--yellow);
            }

            .nav-ideas {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                padding-left: 15px;
            }

            .seller-center,
            .start-selling,
            .nav-ideas a {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: var(--yellow);
                color: var(--brown);
                padding: 9px 15px;
                border-radius: 25px;
                font-size: 10px;
                font-weight: 700;
                white-space: nowrap;
                transition: .25s;
            }

            .seller-center:hover,
            .start-selling:hover,
            .nav-ideas a:hover {
                background: var(--white);
                color: var(--brown);
                transform: translateY(-2px);
            }

            .nav-dropdown {
                position: relative;
            }

            .nav-dropdown-trigger {
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .mega-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 680px;
                background: var(--cream);
                padding: 25px;
                border-radius: 14px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
                z-index: 999;
                margin-top: 15px;
                white-space: normal;
            }

            .nav-dropdown:hover .mega-menu,
            .nav-dropdown:focus-within .mega-menu {
                display: block;
            }

            .mega-menu-header {
                margin-bottom: 20px;
            }

            .mega-menu-header h3 {
                color: var(--brown);
                font-size: 17px;
                margin-bottom: 6px;
            }

            .mega-menu-header p {
                color: #88766D;
                font-size: 11px;
            }

            .mega-menu-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .mega-menu-item {
                display: flex;
                align-items: center;
                min-height: 48px;
                color: var(--brown);
                background: var(--white);
                padding: 12px;
                border-radius: 8px;
                font-size: 11px;
                transition: .2s;
            }

            .mega-menu-item:hover {
                background: var(--yellow);
                transform: translateY(-2px);
            }

            /* =========================
            HERO SLIDESHOW
            ========================= */

            .hero {
                margin: 30px 6%;
                min-height: 440px;
                position: relative;
                overflow: hidden;
                border-radius: 22px;
                display: flex;
                align-items: center;
                background: var(--blue);
            }

            .hero-slides {
                position: absolute;
                inset: 0;
            }

            .hero-slide {
                position: absolute;
                inset: 0;
                opacity: 0;
                transition: opacity 1s;
            }

            .hero-slide.active {
                opacity: 1;
            }

            .hero-slide img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .hero-slide::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    90deg,
                    rgba(68,34,21,.78),
                    rgba(68,34,21,.35),
                    transparent
                );
            }

            .hero-content {
                position: relative;
                z-index: 2;
                padding: 55px 7%;
                max-width: 650px;
                color: var(--white);
            }

            .hero-small {
                font-size: 10px;
                letter-spacing: 3px;
                font-weight: 700;
                color: var(--yellow);
                margin-bottom: 18px;
            }

            .hero h1 {
                font-size: clamp(38px, 5vw, 65px);
                line-height: 1.12;
                font-weight: 800;
                letter-spacing: -2px;
            }

            .hero p {
                font-size: 12px;
                line-height: 1.9;
                margin: 18px 0 25px;
                max-width: 410px;
            }

            .hero-btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: var(--yellow);
                color: var(--brown);
                padding: 13px 23px;
                border-radius: 25px;
                font-size: 11px;
                font-weight: 700;
                transition: .2s;
            }

            .hero-btn:hover {
                background: var(--soft-pink);
                transform: translateY(-3px);
            }

            .hero-arrow {
                position: absolute;
                z-index: 3;
                top: 50%;
                transform: translateY(-50%);
                width: 38px;
                height: 38px;
                border: none;
                border-radius: 50%;
                background: var(--white);
                color: var(--brown);
                cursor: pointer;
            }

            .hero-prev {
                left: 15px;
            }

            .hero-next {
                right: 15px;
            }

            .hero-dots {
                position: absolute;
                z-index: 3;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 8px;
            }

            .hero-dot {
                width: 9px;
                height: 9px;
                border: none;
                border-radius: 20px;
                background: var(--white);
                opacity: .6;
                cursor: pointer;
            }

            .hero-dot.active {
                width: 25px;
                opacity: 1;
                background: var(--yellow);
            }

            /* =========================
            QUICK MENU
            ========================= */

            .quick-menu {
                margin: 0 6% 45px;
                padding: 24px;
                border-radius: 18px;
                background: var(--blue);
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                gap: 15px;
            }

            .quick-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 9px;
                font-size: 11px;
                font-weight: 700;
                transition: .2s;
            }

            .quick-item:hover {
                transform: translateY(-5px);
            }

            .quick-icon {
                width: 53px;
                height: 53px;
                display: grid;
                place-items: center;
                border-radius: 17px;
                background: var(--pink);
                color: var(--white);
                font-size: 20px;
            }

            .quick-item:nth-child(2) .quick-icon {
                background: var(--soft-pink);
                color: var(--brown);
            }

            .quick-item:nth-child(3) .quick-icon {
                background: var(--yellow);
                color: var(--brown);
            }

            .quick-item:nth-child(4) .quick-icon {
                background: var(--pink);
            }

            .quick-item:nth-child(5) .quick-icon {
                background: var(--white);
                color: var(--brown);
            }

            /* =========================
            GENERAL SECTION
            ========================= */

            .section {
                padding: 25px 6% 55px;
            }

            .section-heading {
                display: flex;
                align-items: end;
                justify-content: space-between;
                gap: 15px;
                margin-bottom: 23px;
                color: var(--brown);
            }

            .eyebrow {
                font-size: 10px;
                letter-spacing: 3px;
                font-weight: 700;
                color: var(--green);
                margin-bottom: 6px;
            }

            .section-heading h2 {
                font-size: 26px;
                font-weight: 800;
            }

            .section-heading p {
                font-size: 11px;
                margin-top: 5px;
                opacity: .85;
            }

            .view-all {
                font-size: 11px;
                font-weight: 700;
                color: var(--pink);
                white-space: nowrap;
            }

            .view-all:hover {
                color: var(--green);
            }

            /* =========================
            KATEGORI
            ========================= */

            .category-list {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 22px 17px;
            }

            .category-card {
                display: block;
                background: var(--white);
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 4px 13px rgba(68, 34, 21, .08);
                transition: .25s;
            }

            .category-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(68, 34, 21, .13);
            }

            .category-image {
                width: 100%;
                aspect-ratio: 1 / 1;
                overflow: hidden;
                background: #E9E2D4;
            }

            .category-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: .3s;
            }

            .category-card:hover .category-image img {
                transform: scale(1.06);
            }

            .category-placeholder {
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: 12px;
                padding: 15px;
                color: var(--brown);
                background: var(--blue);
                text-align: center;
            }

            .category-card:nth-child(4n+2) .category-placeholder {
                background: var(--soft-pink);
            }

            .category-card:nth-child(4n+3) .category-placeholder {
                background: var(--yellow);
            }

            .category-card:nth-child(4n) .category-placeholder {
                background: #EAF0E2;
            }

            .category-placeholder i {
                font-size: 32px;
            }

            .category-placeholder span {
                font-size: 11px;
                font-weight: 600;
            }

            .category-info {
                padding: 13px 10px;
                text-align: center;
                min-height: 62px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .category-info h3 {
                color: var(--brown);
                font-size: 11px;
                font-weight: 700;
                line-height: 1.6;
            }

            .category-card:hover .category-info h3 {
                color: var(--green);
            }

            /* =========================
            PRODUCT GRID
            ========================= */

            .products-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 19px;
            }

            .product-card {
                background: var(--white);
                border-radius: 16px;
                overflow: hidden;
                transition: .25s;
                box-shadow: 0 5px 15px rgba(68,34,21,.10);
            }

            .product-card:hover {
                transform: translateY(-5px);
            }

            .product-image {
                height: 205px;
                position: relative;
                overflow: hidden;
                background: var(--blue);
            }

            .product-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: .3s;
            }

            .product-card:hover .product-image img {
                transform: scale(1.05);
            }

            .product-placeholder {
                width: 100%;
                height: 100%;
                display: grid;
                place-items: center;
                color: var(--brown);
                font-size: 40px;
            }

            .product-info {
                padding: 15px;
            }

            .product-category {
                font-size: 10px;
                color: var(--pink);
                font-weight: 600;
                margin-bottom: 6px;
            }

            .product-name {
                font-size: 12px;
                font-weight: 700;
                min-height: 38px;
                margin-bottom: 8px;
            }

            .product-price {
                font-size: 14px;
                font-weight: 800;
                color: var(--green);
            }

            .product-old-price {
                font-size: 10px;
                color: #999;
                text-decoration: line-through;
                margin-top: 3px;
            }

            .product-stock,
            .sold-label {
                font-size: 10px;
                margin-top: 7px;
                color: #80665C;
            }

            .product-detail {
                display: block;
                text-align: center;
                padding: 10px;
                margin-top: 12px;
                border-radius: 25px;
                background: var(--pink);
                color: var(--white);
                font-size: 10px;
                font-weight: 700;
                transition: .2s;
            }

            .product-detail:hover {
                background: var(--green);
            }

            .empty-products {
                grid-column: 1 / -1;
                padding: 40px 20px;
                text-align: center;
                background: var(--blue);
                border-radius: 16px;
                color: var(--brown);
            }

            /* =========================
            PRODUK TERBARU
            ========================= */

            .latest-products {
                margin: 10px 6% 50px;
                padding: 28px;
                border-radius: 20px;
                background: #FFF0B8;
            }

            .latest-products .section-heading {
                margin-bottom: 22px;
            }

            .latest-products .section-heading h2 {
                font-size: 24px;
                font-weight: 800;
            }

            .latest-products .section-subtitle {
                display: block;
                font-size: 10px;
                letter-spacing: 3px;
                font-weight: 700;
                color: var(--pink);
                margin-bottom: 6px;
            }

            .latest-products .see-all {
                font-size: 11px;
                font-weight: 700;
                color: var(--pink);
                white-space: nowrap;
            }

            .latest-product-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 19px;
            }

            .latest-product-card {
                display: block;
                background: var(--white);
                border-radius: 16px;
                overflow: hidden;
                color: var(--brown);
                border: 1px solid #F5D5E0;
                box-shadow: 0 5px 15px rgba(68, 34, 21, .10);
                transition: .25s;
            }

            .latest-product-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(68, 34, 21, .13);
            }

            .latest-product-image {
                height: 205px;
                position: relative;
                overflow: hidden;
                background: var(--blue);
            }

            .latest-product-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: .3s;
            }

            .latest-product-card:hover .latest-product-image img {
                transform: scale(1.05);
            }

            .latest-product-info {
                padding: 15px;
            }

            .latest-category {
                display: block;
                font-size: 10px;
                color: var(--pink);
                font-weight: 600;
                margin-bottom: 6px;
            }

            .latest-product-info h3 {
                font-size: 12px;
                font-weight: 700;
                min-height: 38px;
                margin-bottom: 8px;
                line-height: 1.5;
                color: var(--brown);
            }

            .latest-price {
                font-size: 14px;
                font-weight: 800;
                color: var(--green);
            }

            .latest-old-price {
                display: block;
                font-size: 10px;
                color: #999;
                text-decoration: line-through;
                font-weight: 400;
                margin-top: 3px;
            }

            .latest-sale-label {
                position: absolute;
                top: 10px;
                left: 10px;
                padding: 5px 9px;
                border-radius: 6px;
                background: var(--yellow);
                color: var(--brown);
                font-size: 10px;
                font-weight: 800;
            }

            /* =========================
            FLASH SALE
            ========================= */

            .flash-section {
                margin: 10px 6% 50px;
                padding: 28px;
                border-radius: 20px;
                background: #FCE2EA;
            }

            .flash-heading {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
                margin-bottom: 22px;
                color: var(--brown);
            }

            .flash-title {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .flash-title i {
                font-size: 27px;
                color: var(--pink);
            }

            .flash-title h2 {
                font-size: 24px;
                font-weight: 800;
            }

            .flash-title p {
                font-size: 10px;
            }

            .discount-badge {
                position: absolute;
                top: 10px;
                left: 10px;
                padding: 5px 9px;
                border-radius: 6px;
                background: var(--yellow);
                color: var(--brown);
                font-size: 10px;
                font-weight: 800;
            }

            .flash-progress {
                height: 5px;
                background: #E8D5D9;
                border-radius: 10px;
                overflow: hidden;
                margin-top: 10px;
            }

            .flash-progress span {
                display: block;
                width: 65%;
                height: 100%;
                background: var(--pink);
            }

            .flash-caption {
                font-size: 9px;
                margin-top: 5px;
                color: #80665C;
            }

            /* =========================
            PRODUK TERLARIS
            ========================= */

            .bestseller-section {
                margin: 10px 6% 50px;
                padding: 28px;
                border-radius: 20px;
                background: #FFF0B8;
            }

            .bestseller-section .section-heading {
                margin-bottom: 22px;
            }

            /* =========================
            IDEAS & GUIDES
            ========================= */

            .ideas-section {
                padding: 40px 6% 60px;
                background: #EAF0E2;
            }

            .ideas-section .section-heading {
                margin-bottom: 25px;
            }

            .ideas-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 20px;
            }

            .idea-card {
                background: var(--white);
                border-radius: 17px;
                overflow: hidden;
                transition: .25s;
                box-shadow: 0 5px 15px rgba(68,34,21,.08);
            }

            .idea-card:hover {
                transform: translateY(-5px);
            }

            .idea-image {
                height: 190px;
                overflow: hidden;
            }

            .idea-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: .3s;
            }

            .idea-card:hover .idea-image img {
                transform: scale(1.06);
            }

            .idea-info {
                padding: 17px;
            }

            .idea-category {
                font-size: 9px;
                font-weight: 700;
                letter-spacing: 2px;
                color: var(--pink);
                margin-bottom: 7px;
            }

            .idea-info h3 {
                font-size: 14px;
                margin-bottom: 7px;
            }

            .idea-info p {
                font-size: 10px;
                line-height: 1.8;
                color: #80665C;
                min-height: 55px;
            }

            .idea-link {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                margin-top: 12px;
                font-size: 10px;
                font-weight: 700;
                color: var(--green);
            }

            .idea-link:hover {
                color: var(--pink);
            }

            /* =========================
            FOOTER
            ========================= */

            footer {
                background: var(--green);
                padding: 45px 6% 20px;
                color: var(--white);
            }

            .footer-content {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr;
                gap: 30px;
                padding-bottom: 35px;
            }

            .footer-logo {
                font-size: 26px;
                font-weight: 800;
                margin-bottom: 10px;
            }

            .footer-about p {
                font-size: 10px;
                line-height: 1.9;
                max-width: 280px;
            }

            .footer-column h4 {
                font-size: 12px;
                margin-bottom: 15px;
            }

            .footer-column a {
                display: block;
                font-size: 10px;
                margin-bottom: 10px;
            }

            .footer-column a:hover {
                color: var(--yellow);
            }

            .social-links {
                display: flex;
                gap: 9px;
                margin-top: 15px;
            }

            .social-links a {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                background: var(--yellow);
                color: var(--brown);
            }

            .footer-bottom {
                border-top: 1px solid rgba(255,255,255,.3);
                padding-top: 17px;
                display: flex;
                justify-content: space-between;
                gap: 15px;
                font-size: 9px;
            }

            /* =========================
            RESPONSIVE
            ========================= */

            @media(max-width: 1200px) {
                .main-navigation {
                    grid-template-columns: 1fr auto;
                    gap: 20px;
                }

                .nav-seller {
                    grid-column: 1;
                    grid-row: 1;
                }

                .nav-ideas {
                    grid-column: 2;
                    grid-row: 1;
                    justify-self: end;
                }

                .nav-categories {
                    grid-column: 1 / -1;
                    grid-row: 2;
                    justify-content: center;
                    flex-wrap: wrap;
                    gap: 15px 22px;
                }

                .ideas-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .category-list {
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                }
            }

            @media(max-width: 950px) {
                .top-header {
                    grid-template-columns: 170px 1fr;
                }

                .header-actions {
                    grid-column: 1 / -1;
                    justify-content: flex-end;
                }

                .products-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .footer-content {
                    grid-template-columns: repeat(2, 1fr);
                }

                .category-list {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }

                .mega-menu {
                    width: 600px;
                }

                .latest-product-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media(max-width: 600px) {
                .header {
                    padding-left: 5%;
                    padding-right: 5%;
                }

                .top-header {
                    grid-template-columns: 1fr;
                    gap: 12px;
                }

                .header-actions {
                    grid-column: auto;
                    justify-content: flex-start;
                }

                .main-navigation {
                    display: flex;
                    flex-direction: column;
                    align-items: stretch;
                    gap: 18px;
                }

                .nav-seller {
                    justify-content: space-between;
                }

                .nav-categories {
                    justify-content: flex-start;
                    flex-wrap: nowrap;
                    overflow-x: auto;
                    padding-bottom: 8px;
                    gap: 18px;
                }

                .nav-ideas {
                    justify-content: flex-start;
                }

                .mega-menu {
                    position: fixed;
                    top: auto;
                    left: 5%;
                    width: 90%;
                    max-height: 70vh;
                    overflow-y: auto;
                    margin-top: 12px;
                }

                .mega-menu-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .hero {
                    margin: 18px 4%;
                    min-height: 370px;
                }

                .hero-content {
                    padding: 35px 8%;
                }

                .hero h1 {
                    font-size: 38px;
                }

                .hero p {
                    font-size: 10px;
                }

                .quick-menu {
                    margin: 0 4% 35px;
                    padding: 18px 8px;
                    gap: 10px 4px;
                }

                .quick-icon {
                    width: 42px;
                    height: 42px;
                    font-size: 16px;
                }

                .quick-item {
                    font-size: 9px;
                }

                .section {
                    padding-left: 5%;
                    padding-right: 5%;
                }

                .section-heading h2 {
                    font-size: 21px;
                }

                .section-heading p {
                    font-size: 9px;
                }

                .category-list {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 14px 11px;
                }

                .category-info {
                    padding: 11px 7px;
                    min-height: 58px;
                }

                .category-info h3 {
                    font-size: 10px;
                }

                .products-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 11px;
                }

                .product-image {
                    height: 145px;
                }

                .product-info {
                    padding: 11px;
                }

                .product-name {
                    font-size: 10px;
                }

                .product-price {
                    font-size: 12px;
                }

                .flash-section {
                    margin: 5px 4% 35px;
                    padding: 20px 13px;
                }

                .flash-heading {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .flash-title h2 {
                    font-size: 20px;
                }

                .latest-products,
                .bestseller-section {
                    margin: 5px 4% 35px;
                    padding: 20px 13px;
                }

                .latest-products .section-heading,
                .bestseller-section .section-heading {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .latest-product-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 11px;
                }

                .latest-product-image {
                    height: 145px;
                }

                .latest-product-info {
                    padding: 11px;
                }

                .latest-product-info h3 {
                    font-size: 10px;
                }

                .latest-price {
                    font-size: 12px;
                }

                .ideas-section {
                    padding: 30px 5% 40px;
                }

                .ideas-grid {
                    grid-template-columns: 1fr 1fr;
                    gap: 12px;
                }

                .idea-image {
                    height: 130px;
                }

                .idea-info {
                    padding: 12px;
                }

                .idea-info h3 {
                    font-size: 11px;
                }

                .idea-info p {
                    font-size: 9px;
                }

                .footer-content {
                    grid-template-columns: 1fr 1fr;
                    gap: 25px 15px;
                }

                .footer-bottom {
                    flex-direction: column;
                }
            }
        
/* ==========================================
   DOWNSTAIRS - EDITORIAL 3D REDESIGN
========================================== */

body {
    background: #FFF9EF;
    color: #293321;
}

/* HEADER MELENGKUNG DAN BERDIMENSI */

.header {
    margin: 12px 2.2% 0;
    padding: 17px 4% 0;
    border-radius: 0 0 30px 30px;
    background: #5D7B3D;
    box-shadow:
        0 8px 0 rgba(74, 46, 39, .12),
        0 16px 30px rgba(35, 24, 21, .20);
    border: 1px solid rgba(255,255,255,.16);
}

.logo span {
    letter-spacing: -1.5px;
    font-size: 27px;
}

.logo img {
    filter: drop-shadow(0 4px 5px rgba(0,0,0,.15));
}

.search-box {
    border: 2px solid rgba(165,188,214,.65);
    box-shadow: inset 0 3px 6px rgba(35,24,21,.08);
}

.search-box i {
    color: #5D7B3D;
}

.btn-login {
    background: #5D7B3D;
    color: #FFFFFF;
    border: 1px solid #5D7B3D;
}

.btn-register,
.seller-center,
.start-selling {
    background: #5D7B3D;
    color: #FFFFFF;
    box-shadow: 0 4px 0 rgba(41,51,33,.20);
}

.cart-count,
.nav-ideas a {
    background: #F6C94D;
    color: #293321;
    box-shadow: 0 4px 0 rgba(35,24,21,.15);
}

.btn-register:hover,
.seller-center:hover,
.start-selling:hover,
.nav-ideas a:hover {
    background: #A7C7E4;
    color: #293321;
}

.profile-avatar {
    background: #A7C7E4;
    color: #293321;
    box-shadow: 0 3px 8px rgba(0,0,0,.15);
}

.main-navigation {
    padding-top: 20px;
    padding-bottom: 22px;
}

.nav-categories > a,
.nav-dropdown-trigger {
    font-size: 11px;
    letter-spacing: .2px;
}

.nav-categories > a:hover,
.nav-dropdown-trigger:hover,
.favorite-link:hover {
    color: #A7C7E4;
}

.mega-menu {
    border: 1px solid rgba(77,14,18,.12);
    box-shadow: 0 18px 35px rgba(35,24,21,.20);
}

/* HERO */

.hero {
    min-height: 490px;
    margin-top: 42px;
    border-radius: 28px;
    background: #A7C7E4;
    box-shadow:
        0 12px 0 rgba(74,46,39,.10),
        0 22px 40px rgba(35,24,21,.16);
    border: 5px solid #FFFFFF;
}

.hero-slide::after {
    background: linear-gradient(
        90deg,
        rgba(41,51,33,.48),
        rgba(41,51,33,.18),
        transparent
    );
}

.hero-content {
    max-width: 720px;
}

.hero-small {
    display: inline-block;
    padding: 9px 15px;
    border-radius: 30px;
    background: #F6C94D;
    color: #5D7B3D;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: clamp(42px, 6vw, 76px);
    line-height: 1.04;
    text-shadow: 0 5px 12px rgba(35,24,21,.15);
}

.hero-btn {
    background: #F6C94D;
    color: #5D7B3D;
    box-shadow: 0 6px 0 rgba(35,24,21,.22);
}

.hero-btn:hover {
    background: #A7C7E4;
    color: #293321;
}

.hero-arrow {
    box-shadow: 0 5px 12px rgba(35,24,21,.18);
}

.hero-dot.active {
    background: #F6C94D;
}

/* FLASH SALE */

.flash-section {
    position: relative;
    overflow: hidden;
    margin-top: 20px;
    padding: 35px;
    border-radius: 28px;
    background: #5D7B3D;
    color: #FFFFFF;
    box-shadow:
        0 9px 0 rgba(35,24,21,.12),
        0 18px 30px rgba(35,24,21,.14);
}

.flash-section::before {
    content: "";
    position: absolute;
    width: 230px;
    height: 230px;
    right: -65px;
    top: -95px;
    border-radius: 50%;
    background: #A7C7E4;
    opacity: .22;
}

.flash-heading,
.flash-section .products-grid {
    position: relative;
    z-index: 1;
}

.flash-heading {
    color: #FFFFFF;
}

.flash-title i {
    color: #F6C94D;
}

.flash-title h2 {
    font-size: 29px;
    letter-spacing: -.8px;
}

.flash-section .view-all {
    color: #F6C94D;
}

.flash-section .product-card {
    border: 2px solid rgba(255,255,255,.45);
    box-shadow: 0 8px 18px rgba(35,24,21,.18);
}

.flash-section .product-detail {
    background: #5D7B3D;
    color: #FFFFFF;
}

.flash-section .product-detail:hover {
    background: #A7C7E4;
    color: #293321;
}

/* QUICK MENU */

.quick-menu {
    background: #A7C7E4;
    border: 1px solid rgba(74,46,39,.10);
    box-shadow: 0 8px 0 rgba(35,24,21,.08);
}

.quick-icon {
    background: #5D7B3D;
    box-shadow: 0 5px 0 rgba(35,24,21,.12);
}

.quick-item:nth-child(2) .quick-icon {
    background: #F6C94D;
}

.quick-item:nth-child(3) .quick-icon {
    background: #293321;
    color: #FFFFFF;
}

.quick-item:nth-child(4) .quick-icon {
    background: #5D7B3D;
}

.quick-item:nth-child(5) .quick-icon {
    background: #FFFFFF;
    color: #5D7B3D;
}

/* JUDUL SECTION */

.eyebrow {
    color: #5D7B3D;
    letter-spacing: 2.5px;
}

.section-heading h2 {
    color: #293321;
    letter-spacing: -.8px;
}

.view-all,
.latest-products .see-all {
    color: #5D7B3D;
}

.view-all:hover,
.latest-products .see-all:hover {
    color: #A7C7E4;
}

/* KATEGORI */

.category-card {
    border-radius: 20px;
    border: 1px solid rgba(74,46,39,.10);
    box-shadow:
        0 6px 0 rgba(74,46,39,.08),
        0 12px 20px rgba(35,24,21,.10);
}

.category-card:hover {
    transform: translateY(-7px) rotate(-.5deg);
    box-shadow:
        0 9px 0 rgba(74,46,39,.08),
        0 18px 28px rgba(35,24,21,.15);
}

.category-placeholder {
    background: #A7C7E4;
}

.category-card:nth-child(4n+2) .category-placeholder {
    background: #F6C94D;
}

.category-card:nth-child(4n+3) .category-placeholder {
    background: #5D7B3D;
    color: #FFFFFF;
}

.category-card:nth-child(4n) .category-placeholder {
    background: #293321;
    color: #FFFFFF;
}

.category-info h3 {
    color: #293321;
}

/* PRODUK TERBARU */

.latest-products {
    background: #A7C7E4;
    border-radius: 28px;
    box-shadow: 0 9px 0 rgba(35,24,21,.10);
}

.latest-products .section-subtitle {
    color: #5D7B3D;
}

.latest-product-card,
.product-card {
    border-radius: 20px;
    box-shadow:
        0 6px 0 rgba(74,46,39,.08),
        0 12px 22px rgba(35,24,21,.10);
    transition: .25s ease;
}

.latest-product-card:hover,
.product-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 17px 28px rgba(35,24,21,.17);
}

.latest-product-image,
.product-image {
    background: #F6C94D;
}

.latest-category,
.product-category {
    color: #5D7B3D;
}

.latest-price,
.product-price {
    color: #5D7B3D;
}

.latest-sale-label,
.discount-badge {
    background: #F6C94D;
    color: #5D7B3D;
    border-radius: 20px;
}

/* FLASH SALE DAN BEST SELLER */

.flash-progress span {
    background: #5D7B3D;
}

.flash-progress {
    background: #A7C7E4;
}

.bestseller-section {
    background: #F6C94D;
    border-radius: 28px;
    box-shadow: 0 9px 0 rgba(35,24,21,.08);
}

/* IDEAS & GUIDES */

.ideas-section {
    background: #A7C7E4;
    border-radius: 32px 32px 0 0;
}

.idea-card {
    border-radius: 20px;
    box-shadow:
        0 6px 0 rgba(74,46,39,.08),
        0 12px 22px rgba(35,24,21,.10);
}

.idea-card:hover {
    transform: translateY(-7px);
}

.idea-category {
    color: #5D7B3D;
}

.idea-link {
    color: #5D7B3D;
}

/* FOOTER */

footer {
    background: #5D7B3D;
    border-top: 8px solid #5D7B3D;
}

.social-links a {
    background: #F6C94D;
    color: #5D7B3D;
    box-shadow: 0 4px 0 rgba(0,0,0,.18);
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .header {
        margin-left: 2%;
        margin-right: 2%;
        padding-left: 4%;
        padding-right: 4%;
    }

    .flash-section {
        padding: 25px;
    }
}

@media(max-width: 600px) {
    .header {
        margin: 0;
        border-radius: 0 0 23px 23px;
        padding: 15px 5% 0;
    }

    .hero {
        margin-top: 25px;
        border-radius: 21px;
        min-height: 370px;
    }

    .flash-section {
        border-radius: 22px;
        padding: 20px 13px;
    }

    .latest-products,
    .bestseller-section {
        border-radius: 22px;
    }

    .ideas-section {
        border-radius: 23px 23px 0 0;
    }
}

/* HEADER TANPA SUDUT MELENGKUNG */
.header {
    margin: 0;
    border-radius: 0;
    box-shadow: 0 5px 18px rgba(35, 24, 21, .16);
}

/* FLASH SALE COUNTDOWN */
.flash-countdown {
    display: inline-flex;
    width: fit-content;
    max-width: 100%;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: nowrap;
    gap: 8px;
    background: #5D7B3D;
    color: #FFFFFF;
    padding: 5px 9px;
    border-radius: 6px;
    margin-bottom: 10px;
    box-shadow: 0 2px 5px rgba(35, 24, 21, .08);
}
.countdown-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .4px;
}
.countdown-label i { color: #F6C94D; font-size: 13px; }
.countdown-timer { display: flex; align-items: center; gap: 4px; }
.countdown-box {
    min-width: 32px;
    padding: 3px 5px;
    border-radius: 5px;
    background: #F6C94D;
    color: #293321;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.countdown-box strong {
    font-size: 13px;
    line-height: 1.1;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}
.countdown-box small { font-size: 6px; font-weight: 700; margin-top: 2px; }
.countdown-separator { color: #F6C94D; font-size: 13px; font-weight: 800; }
@media(max-width:600px) {
    .flash-countdown {
    display: inline-flex;
    width: fit-content;
    max-width: 100%;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: nowrap;
    gap: 8px;
    background: #5D7B3D;
    color: #FFFFFF;
    padding: 5px 9px;
    border-radius: 6px;
    margin-bottom: 10px;
    box-shadow: 0 2px 5px rgba(35, 24, 21, .08);
}
}@media(max-width: 600px) {
    .flash-countdown {
    display: inline-flex;
    width: fit-content;
    max-width: 100%;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: nowrap;
    gap: 8px;
    background: #5D7B3D;
    color: #FFFFFF;
    padding: 5px 9px;
    border-radius: 6px;
    margin-bottom: 10px;
    box-shadow: 0 2px 5px rgba(35, 24, 21, .08);
}

    .countdown-timer {
        width: 100%;
        justify-content: center;
    }
}

/* HEADER TANPA SUDUT MELENGKUNG */
.header {
    margin: 0;
    border-radius: 0;
    box-shadow: 0 5px 18px rgba(35, 24, 21, .16);
}

/* FORCE GREEN HEADER BUTTONS */
.header .btn-login,
.header .btn-register,
.header .seller-center {
    background: #5D7B3D !important;
    color: #FFFFFF !important;
    border: 1px solid #5D7B3D !important;
    box-shadow: none !important;
}

.header .btn-login:hover,
.header .btn-register:hover,
.header .seller-center:hover {
    background: #293321 !important;
    color: #FFFFFF !important;
}

/* OVERRIDE WARNA BANNER MENJADI HIJAU */
.hero-slide::after {
    background: linear-gradient(
        90deg,
        rgba(41,51,33,.65),
        rgba(93,123,61,.35),
        transparent
    ) !important;
}

.hero-content h1,
.hero-content p,
.hero-content .hero-small {
    color: #FFFFFF !important;
}

.logo span {
    color: #FFFFFF !important;
}

.footer-logo {
    color: #FFFFFF !important;
}

footer {
    background: #5D7B3D !important;
}
</style>
    </head>

    <body>

        <!-- HEADER -->

        <header class="header">

            <div class="top-header">

                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('images/logo-downstairs.png') }}" alt="Logo Downstairs">
                    <span>downstairs.</span>
                </a>

                <form action="{{ route('products.index') }}" method="GET" class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari furniture, dekorasi, atau produk..."
                    >
                </form>

                <div class="header-actions">

                    <a href="{{ route('cart.index') }}" class="cart-link" title="Keranjang">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="cart-count">{{ auth()->check() ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') : 0 }}</span>
                    </a>

                    @auth

                        <a href="{{ url('/wishlist') }}" class="favorite-link" title="Produk Disukai">
                            <i class="fa-regular fa-heart"></i>
                        </a>

                        <div class="profile-dropdown">
                            <details>
                                <summary class="profile-trigger">
                                    <div class="profile-avatar">
                                        <img
                                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=F6C94D&color=442215"
                                            alt="Foto Profil"
                                        >
                                    </div>

                                    <span>{{ auth()->user()->name }}</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </summary>

                                <div class="profile-menu">

                                    <div class="profile-menu-header">
                                        <strong>{{ auth()->user()->name }}</strong>
                                        <small>{{ auth()->user()->email }}</small>
                                    </div>

                                    <a href="{{ route('customer.profile') }}">
                                        <i class="fa-solid fa-user"></i>
                                        Profile Saya
                                    </a>

                                    <a href="{{ route('customer.profile') }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit Profile
                                    </a>

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="logout-button">
                                            <i class="fa-solid fa-right-from-bracket"></i>
                                            Logout
                                        </button>
                                    </form>

                                </div>
                            </details>
                        </div>

                    @else

                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-register">Sign Up</a>

                    @endauth

                </div>

            </div>

            <!-- NAVIGASI UTAMA -->

            <nav class="main-navigation">


<div class="nav-seller">

    <a href="{{ route('seller.register') }}" class="seller-center">
        Seller Center
    </a>

    @auth
        @if(auth()->user()->reseller_status === 'approved')

            <a href="{{ route('reseller.dashboard') }}" class="seller-center">
                <i class="fa-solid fa-store"></i>
                Toko Saya
            </a>

        @endif
    @endauth

</div>

                <div class="nav-categories">

                    <div class="nav-dropdown">

                        <a href="{{ route('products.index') }}" class="nav-dropdown-trigger">
                            Semua Produk
                            <i class="fa-solid fa-chevron-down"></i>
                        </a>

                        <div class="mega-menu">

                            <div class="mega-menu-header">
                                <h3>Jelajahi Semua Kategori</h3>
                                <p>Temukan berbagai kebutuhan untuk membuat rumah terasa lebih nyaman.</p>
                            </div>

                            <div class="mega-menu-grid">

                                @foreach($categories as $category)
                                    <a
                                        href="{{ route('products.index', ['kategori' => $category->slug]) }}"
                                        class="mega-menu-item"
                                    >
                                        {{ $category->name }}
                                    </a>
                                @endforeach

                            </div>

                        </div>

                    </div>

                    <a href="{{ route('products.index', ['kategori' => 'furniture']) }}">Furniture</a>
                    <a href="{{ route('products.index', ['kategori' => 'dekorasi']) }}">Dekorasi</a>
                    <a href="{{ route('products.index', ['kategori' => 'living-room']) }}">Living Room</a>
                    <a href="{{ route('products.index', ['kategori' => 'kitchen-set']) }}">Kitchen Set</a>
                    <a href="{{ route('products.index', ['kategori' => 'dining-area']) }}">Dining Area</a>
                    <a href="{{ route('products.index', ['kategori' => 'penyimpanan']) }}">Penyimpanan</a>

                </div>

                <div class="nav-ideas">
                    <a href="{{ route('ideas.index') }}">
                        <i class="fa-solid fa-lightbulb"></i>
                        Ideas & Guides
                    </a>
                </div>

            </nav>

        </header>

        <!-- HERO SLIDESHOW -->

        <section class="hero">

            <div class="hero-slides">

                <div class="hero-slide active">
                    <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1800&q=85" alt="Living Room">
                </div>

                <div class="hero-slide">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=85" alt="Home Interior">
                </div>

                <div class="hero-slide">
                    <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1800&q=85" alt="Home Decoration">
                </div>

            </div>

            <div class="hero-content">

                <div class="hero-small">DOWNSTAIRS - HOME & LIVING</div>

                <h1>
                    Make Your<br>
                    Home More<br>
                    Alive.
                </h1>

                <p>
                    Temukan furniture dan dekorasi pilihan untuk membuat
                    setiap sudut rumah terasa lebih nyaman dan bermakna.
                    Make yourself at home.
                </p>

                <a href="{{ route('products.index') }}" class="hero-btn">
                    Explore Collection
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <button class="hero-arrow hero-prev" type="button" aria-label="Foto sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button class="hero-arrow hero-next" type="button" aria-label="Foto berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="hero-dots">
                <button class="hero-dot active" type="button" aria-label="Slide 1"></button>
                <button class="hero-dot" type="button" aria-label="Slide 2"></button>
                <button class="hero-dot" type="button" aria-label="Slide 3"></button>
            </div>

        </section>
<!-- FLASH SALE -->
<!-- FLASH SALE -->

        <section class="flash-section" id="flash-sale">

            <div class="flash-heading">

                <div class="flash-title">
                    <i class="fa-solid fa-bolt"></i>

                    <div>
                        <h2>Flash Sale!</h2>
                        <p>Jangan sampai kelewatan promo menarik dari Downstairs.</p>
                    </div>
                </div>

                <a href="{{ route('products.index') }}" class="view-all">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="flash-countdown">
                <div class="countdown-label">
                    <i class="fa-regular fa-clock"></i>
                    <span>FLASH SALE BERAKHIR DALAM</span>
                </div>
                <div class="countdown-timer">
                    <div class="countdown-box"><strong id="flash-hours">00</strong><small>JAM</small></div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-box"><strong id="flash-minutes">00</strong><small>MENIT</small></div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-box"><strong id="flash-seconds">00</strong><small>DETIK</small></div>
                </div>
            </div>
            <div class="products-grid">

                @forelse($flashSaleProducts as $product)

                    <div class="product-card">

                        <div class="product-image">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="product-placeholder">
                                    <i class="fa-solid fa-couch"></i>
                                </div>
                            @endif

                            @if($product->price > 0 && $product->sale_price > 0 && $product->sale_price < $product->price)

                                <span class="discount-badge">
                                    -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                </span>

                            @endif

                        </div>

                        <div class="product-info">

                            <div class="product-category">
                                {{ $product->category->name ?? 'Home & Living' }}
                            </div>

                            <h3 class="product-name">{{ $product->name }}</h3>

                            <div class="product-price">
                                Rp {{ number_format($product->sale_price, 0, ',', '.') }}
                            </div>

                            <div class="product-old-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <div class="flash-progress">
                                <span></span>
                            </div>

                            <div class="flash-caption">
                                Promo terbatas
                            </div>

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="product-detail"
                            >
                                Ambil Promo
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="empty-products">
                        <i class="fa-solid fa-bolt fa-2x"></i>
                        <h3 style="margin-top:10px">Belum Ada Flash Sale</h3>
                        <p style="font-size:11px;margin-top:5px">
                            Nantikan promo menarik dari Downstairs!
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

<!-- BELANJA BERDASARKAN KATEGORI -->

        <section class="section">

            <div class="section-heading">

                <div>
                    <div class="eyebrow">FIND YOUR STYLE</div>
                    <h2>Belanja Berdasarkan Kategori</h2>
                    <p>Temukan pilihan yang cocok untuk setiap sudut rumahmu.</p>
                </div>

                <a href="{{ route('products.index') }}" class="view-all">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="category-list">

                @forelse($categories as $category)

                    <a
                        href="{{ route('products.index', ['kategori' => $category->slug]) }}"
                        class="category-card"
                    >

                        <div class="category-image">

                            @if($category->image)
                                <img
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name }}"
                                >
                            @else
                                <div class="category-placeholder">
                                    <i class="fa-solid fa-house"></i>
                                    <span>{{ $category->name }}</span>
                                </div>
                            @endif

                        </div>

                        <div class="category-info">
                            <h3>{{ $category->name }}</h3>
                        </div>

                    </a>

                @empty

                    <div class="empty-products">
                        <i class="fa-solid fa-box-open fa-2x"></i>
                        <h3 style="margin-top:10px">Belum Ada Kategori</h3>
                        <p style="font-size:11px;margin-top:5px">
                            Kategori produk akan ditampilkan di sini.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        <!-- PRODUK TERBARU -->

        <section class="latest-products">

            <div class="section-heading">

                <div>
                    <span class="section-subtitle">OUR COLLECTION</span>
                    <h2>Produk Terbaru</h2>
                    <p>Temukan pilihan terbaru untuk melengkapi sudut rumahmu.</p>
                </div>

                <a href="{{ route('products.index') }}" class="see-all">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="latest-product-grid">

                @forelse($featuredProducts as $product)

                    <a
                        href="{{ route('products.show', $product->slug) }}"
                        class="latest-product-card"
                    >

                        <div class="latest-product-image">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="product-placeholder">
                                    <i class="fa-solid fa-couch"></i>
                                </div>
                            @endif

                            @if($product->price > 0 && $product->sale_price > 0 && $product->sale_price < $product->price)
                                <span class="latest-sale-label">SALE</span>
                            @endif

                        </div>

                        <div class="latest-product-info">

                            <span class="latest-category">
                                {{ $product->category->name ?? 'Home & Living' }}
                            </span>

                            <h3>{{ $product->name }}</h3>

                            <div class="latest-price">

                                @if($product->price > 0 && $product->sale_price > 0 && $product->sale_price < $product->price)

                                    Rp {{ number_format($product->sale_price, 0, ',', '.') }}

                                    <span class="latest-old-price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>

                                @else

                                    Rp {{ number_format($product->price, 0, ',', '.') }}

                                @endif

                            </div>

                        </div>

                    </a>

                @empty

                    <div class="empty-products">
                        Belum ada produk terbaru.
                    </div>

                @endforelse

            </div>

        </section>

        <!-- PRODUK TERLARIS -->

        <section class="bestseller-section">

            <div class="section-heading">

                <div>
                    <div class="eyebrow">CUSTOMER FAVORITES</div>
                    <h2>Produk Terlaris</h2>
                    <p>Produk favorit yang banyak diminati pelanggan.</p>
                </div>

                <a href="{{ route('products.index') }}" class="view-all">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="products-grid">

                @forelse($bestSellerProducts as $product)

                    <div class="product-card">

                        <div class="product-image">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="product-placeholder">
                                    <i class="fa-solid fa-couch"></i>
                                </div>
                            @endif

                        </div>

                        <div class="product-info">

                            <div class="product-category">
                                {{ $product->category->name ?? 'Home & Living' }}
                            </div>

                            <h3 class="product-name">{{ $product->name }}</h3>

                            <div class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <div class="sold-label">
                                <i class="fa-solid fa-fire"></i>
                                Terjual {{ number_format($product->total_sold ?? 0) }} produk
                            </div>

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="product-detail"
                            >
                                Lihat Produk
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="empty-products">
                        <i class="fa-solid fa-box-open fa-2x"></i>
                        <h3 style="margin-top:10px">Belum Ada Produk Terlaris</h3>
                        <p style="font-size:11px;margin-top:5px">
                            Produk yang sudah terjual akan muncul di sini.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        <!-- IDEAS & GUIDES -->

        <section class="ideas-section" id="ideas-guides">

            <div class="section-heading">

                <div>
                    <div class="eyebrow">GET INSPIRED</div>
                    <h2>Ideas & Guides</h2>
                    <p>Inspirasi kecil untuk membuat rumah terasa lebih istimewa.</p>
                </div>

                <a href="{{ route('ideas.index') }}" class="view-all">
                    Explore Products <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="ideas-grid">

                <article class="idea-card">

                    <div class="idea-image">
                        <img
                            src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=800&q=85"
                            alt="Living Room Inspiration"
                        >
                    </div>

                    <div class="idea-info">
                        <div class="idea-category">LIVING ROOM</div>
                        <h3>Make Your Living Room Cozy</h3>
                        <p>
                            Padukan sofa nyaman, meja kopi, karpet lembut,
                            dan dekorasi sederhana untuk ruang keluarga.
                        </p>
                        <a href="{{ route('ideas.index') }}" class="idea-link">
                            Temukan Produknya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

                <article class="idea-card">

                    <div class="idea-image">
                        <img
                            src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=85"
                            alt="Dining Area Inspiration"
                        >
                    </div>

                    <div class="idea-info">
                        <div class="idea-category">DINING AREA</div>
                        <h3>A Lovely Dining Corner</h3>
                        <p>
                            Ciptakan suasana makan yang hangat dengan
                            meja kayu, kursi nyaman, dan vas bunga.
                        </p>
                        <a href="{{ route('ideas.index') }}" class="idea-link">
                            Temukan Produknya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

                <article class="idea-card">

                    <div class="idea-image">
                        <img
                            src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=800&q=85"
                            alt="Kitchen Inspiration"
                        >
                    </div>

                    <div class="idea-info">
                        <div class="idea-category">KITCHEN</div>
                        <h3>Organize Your Kitchen</h3>
                        <p>
                            Gunakan rak, wadah penyimpanan, dan perlengkapan
                            dapur agar ruangan lebih rapi.
                        </p>
                        <a href="{{ route('ideas.index') }}" class="idea-link">
                            Temukan Produknya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

                <article class="idea-card">

                    <div class="idea-image">
                        <img
                            src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=800&q=85"
                            alt="Bedroom Inspiration"
                        >
                    </div>

                    <div class="idea-info">
                        <div class="idea-category">BEDROOM</div>
                        <h3>A Calm and Cozy Bedroom</h3>
                        <p>
                            Tambahkan lampu tidur, meja samping,
                            sprei lembut, dan hiasan dinding.
                        </p>
                        <a href="{{ route('ideas.index') }}" class="idea-link">
                            Temukan Produknya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

            </div>

        </section>

        <!-- FOOTER -->

        <footer>

            <div class="footer-content">

                <div class="footer-about">

                    <div class="footer-logo">downstairs.</div>

                    <p>
                        Temukan furniture dan dekorasi pilihan untuk membuat
                        setiap sudut rumah terasa lebih nyaman dan bermakna.
                        Make yourself at home.
                    </p>

                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    </div>

                </div>

                <div class="footer-column">
                    <h4>Explore</h4>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('products.index') }}">Semua Produk</a>
                    <a href="{{ route('products.index') }}">Kategori</a>
                    <a href="#flash-sale">Flash Sale</a>
                    <a href="{{ route('ideas.index') }}">Ideas & Guides</a>
                </div>

                <div class="footer-column">
                    <h4>My Account</h4>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar Akun</a>
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                    <a href="{{ route('orders.index') }}">Pesanan Saya</a>
                </div>

                <div class="footer-column">
                    <h4>Partner</h4>
                    <a href="{{ route('seller.register') }}">Daftar Reseller</a>
                    <a href="{{ route('seller.register') }}">Mulai Berjualan</a>
                </div>

            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} Downstairs. All Rights Reserved.</span>
                <span>A little place to feel at home.</span>
            </div>

        </footer>

        <!-- HERO SLIDESHOW SCRIPT -->

        <script>
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-dot');
            const nextButton = document.querySelector('.hero-next');
            const prevButton = document.querySelector('.hero-prev');

            let currentSlide = 0;
            let slideTimer;

            function showSlide(index) {
                if (slides.length === 0) return;

                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                currentSlide = (index + slides.length) % slides.length;

                slides[currentSlide].classList.add('active');

                if (dots[currentSlide]) {
                    dots[currentSlide].classList.add('active');
                }
            }

            function startSlideTimer() {
                clearInterval(slideTimer);

                slideTimer = setInterval(() => {
                    showSlide(currentSlide + 1);
                }, 5000);
            }

            if (slides.length > 0) {

                if (nextButton) {
                    nextButton.addEventListener('click', () => {
                        showSlide(currentSlide + 1);
                        startSlideTimer();
                    });
                }

                if (prevButton) {
                    prevButton.addEventListener('click', () => {
                        showSlide(currentSlide - 1);
                        startSlideTimer();
                    });
                }

                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        showSlide(index);
                        startSlideTimer();
                    });
                });

                startSlideTimer();
            }
        
// FLASH SALE COUNTDOWN - BERAKHIR SETIAP PUKUL 23:59
(function () {
    const hoursEl = document.getElementById('flash-hours');
    const minutesEl = document.getElementById('flash-minutes');
    const secondsEl = document.getElementById('flash-seconds');

    if (!hoursEl || !minutesEl || !secondsEl) return;

    function updateFlashCountdown() {
        const now = new Date();
        const deadline = new Date(now);
        deadline.setHours(23, 59, 59, 999);

        let remaining = Math.max(0, Math.floor((deadline - now) / 1000));

        const hours = Math.floor(remaining / 3600);
        remaining %= 3600;

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        hoursEl.textContent = String(hours).padStart(2, '0');
        minutesEl.textContent = String(minutes).padStart(2, '0');
        secondsEl.textContent = String(seconds).padStart(2, '0');
    }

    updateFlashCountdown();
    setInterval(updateFlashCountdown, 1000);
})();
</script>

    </body>
    </html>







