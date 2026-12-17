
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --olive: #B9C255;
            --green: #687B58;
            --dark: #26352B;
            --darker: #1D2922;
            --card: #344438;
            --cream: #FEEB9C;
            --warm-cream: #F3E8D0;
            --brown: #442215;
            --white: #FFFFFF;
            --muted: #C5CBBF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark);
            color: var(--white);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font-family: inherit;
        }

        /* HEADER */

        .header {
            background: var(--darker);
            padding: 17px 6% 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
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
        }

        .logo img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .logo span {
            font-size: 24px;
            font-weight: 800;
            color: var(--olive);
        }

        .search-box {
            height: 46px;
            background: #35443A;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 0 19px;
            gap: 12px;
        }

        .search-box i {
            color: var(--olive);
        }

        .search-box input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: white;
        }

        .search-box input::placeholder {
            color: #B9C2B9;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-link {
            font-size: 20px;
            color: var(--cream);
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -9px;
            right: -10px;
            background: var(--olive);
            color: var(--dark);
            border-radius: 50%;
            font-size: 9px;
            width: 17px;
            height: 17px;
            display: grid;
            place-items: center;
        }

        .btn {
            padding: 10px 21px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-login {
            border: 1px solid var(--olive);
            color: var(--olive);
            background: transparent;
        }

        .nav-links {
            display: flex;
            gap: 27px;
            padding: 19px 0;
            margin-top: 10px;
            font-size: 12px;
        }

        .nav-links a:hover {
            color: var(--olive);
        }

        /* CART */

        .cart-container {
            padding: 50px 6% 75px;
            min-height: 65vh;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--olive);
            font-size: 10px;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }

        .page-heading h1 {
            font-size: 30px;
            font-weight: 700;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
        }

        .alert-success {
            background: rgba(104,123,88,.25);
            color: #E4F0D5;
            border: 1px solid var(--green);
            border-radius: 10px;
            padding: 13px 18px;
            margin-bottom: 22px;
            font-size: 12px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 330px;
            gap: 25px;
            align-items: start;
        }

        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 115px 1fr;
            gap: 20px;
            padding: 18px;
            background: var(--card);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 14px;
        }

        .cart-image {
            width: 115px;
            height: 115px;
            border-radius: 10px;
            background: var(--warm-cream);
            overflow: hidden;
        }

        .cart-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            color: var(--brown);
            font-size: 35px;
        }

        .cart-info {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .cart-info h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .cart-price {
            color: var(--cream);
            font-size: 14px;
            font-weight: 700;
        }

        .cart-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-form label {
            font-size: 11px;
            color: var(--muted);
        }

        .quantity-input {
            width: 65px;
            padding: 7px;
            border-radius: 7px;
            border: 1px solid rgba(255,255,255,.2);
            background: var(--dark);
            color: white;
            text-align: center;
            outline: none;
        }

        .btn-update {
            background: var(--olive);
            color: var(--dark);
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-delete {
            background: transparent;
            color: #FF9A91;
            border: none;
            font-size: 11px;
            cursor: pointer;
        }

        .btn-delete:hover {
            color: #FF5D50;
        }

        /* SUMMARY */

        .summary {
            background: var(--darker);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 14px;
            padding: 23px;
            position: sticky;
            top: 20px;
        }

        .summary h2 {
            font-size: 17px;
            margin-bottom: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 15px;
        }

        .summary-total {
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 18px;
            margin-top: 18px;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .btn-checkout {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--olive);
            color: var(--dark);
            padding: 13px;
            border-radius: 30px;
            border: none;
            font-size: 12px;
            font-weight: 700;
            margin-top: 22px;
            cursor: pointer;
        }

        .btn-checkout:hover {
            background: var(--cream);
        }

        .btn-shopping {
            display: block;
            text-align: center;
            margin-top: 14px;
            color: var(--cream);
            font-size: 11px;
        }

        /* EMPTY CART */

        .empty-cart {
            text-align: center;
            padding: 75px 20px;
            background: var(--card);
            border-radius: 16px;
        }

        .empty-cart i {
            font-size: 55px;
            color: var(--olive);
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .empty-cart p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 25px;
        }

        .empty-cart a {
            display: inline-block;
            background: var(--olive);
            color: var(--dark);
            padding: 12px 25px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        /* FOOTER */

        footer {
            background: var(--darker);
            border-top: 1px solid rgba(255,255,255,.08);
            padding: 40px 6% 22px;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: var(--muted);
            font-size: 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary {
                position: static;
            }

            .top-header {
                grid-template-columns: 170px 1fr;
            }

            .header-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }

        @media(max-width: 600px) {
            .header {
                padding-left: 5%;
                padding-right: 5%;
            }

            .top-header {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .header-actions {
                grid-column: auto;
                justify-content: flex-start;
            }

            .nav-links {
                gap: 18px;
                overflow-x: auto;
                white-space: nowrap;
            }

            .cart-container {
                padding: 35px 5% 55px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .cart-item {
                grid-template-columns: 85px 1fr;
                gap: 12px;
                padding: 12px;
            }

            .cart-image {
                width: 85px;
                height: 85px;
            }

            .cart-info h3 {
                font-size: 12px;
            }

            .cart-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }
    
        /* ===== DOWNSTAIRS CART REDESIGN ===== */

        :root {
            --olive: #5D7B3D;
            --green: #5D7B3D;
            --dark: #293321;
            --darker: #FFFFFF;
            --card: #FFFFFF;
            --cream: #F6C94D;
            --warm-cream: #FFF9EF;
            --brown: #442215;
            --white: #293321;
            --muted: #85877D;
        }

        body {
            background: #FFF9EF;
            color: #293321;
        }

        .header {
            background: #FFFFFF;
            padding: 17px 6% 0;
            border-bottom: 1px solid #EEE9DE;
            box-shadow: 0 3px 15px rgba(41,51,33,.04);
        }

        .logo span {
            color: #5D7B3D;
        }

        .search-box {
            background: #F8F7F1;
            border: 1px solid #EEE9DE;
        }

        .search-box i {
            color: #5D7B3D;
        }

        .search-box input {
            color: #293321;
        }

        .search-box input::placeholder {
            color: #99998F;
        }

        .cart-link {
            color: #5D7B3D;
        }

        .cart-count {
            background: #E4568D;
            color: #FFFFFF;
        }

        .btn-login {
            border: 1px solid #5D7B3D;
            color: #5D7B3D;
            background: #FFFFFF;
        }

        .nav-links {
            border-top: 1px solid #F2F0E9;
            color: #514F46;
        }

        .nav-links a:hover {
            color: #E4568D;
        }

        .cart-container {
            max-width: 1440px;
            margin: auto;
            padding: 48px 6% 85px;
        }

        .page-heading {
            margin-bottom: 32px;
        }

        .eyebrow {
            color: #E4568D;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .page-heading h1 {
            color: #293321;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .page-heading p {
            color: #85877D;
            font-size: 13px;
        }

        .alert-success {
            background: #EDF4E7;
            color: #4D7134;
            border: 1px solid #D9E8CC;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .cart-layout {
            grid-template-columns: minmax(0, 1fr) 350px;
            gap: 25px;
        }

        .cart-list {
            gap: 17px;
        }

        .cart-item {
            grid-template-columns: 145px minmax(0, 1fr);
            gap: 23px;
            padding: 20px;
            background: #FFFFFF;
            border: 1px solid #EEE9DE;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(41,51,33,.035);
            transition: .2s ease;
        }

        .cart-item:hover {
            border-color: #D6DFC9;
            box-shadow: 0 9px 25px rgba(41,51,33,.07);
            transform: translateY(-2px);
        }

        .cart-image {
            width: 145px;
            height: 145px;
            border-radius: 13px;
            background: #F5F1E8;
        }

        .cart-image img {
            transition: transform .3s ease;
        }

        .cart-item:hover .cart-image img {
            transform: scale(1.04);
        }

        .image-placeholder {
            color: #5D7B3D;
        }

        .cart-info h3 {
            color: #293321;
            font-size: 16px;
            font-weight: 700;
        }

        .cart-price {
            color: #5D7B3D;
            font-size: 16px;
            font-weight: 800;
        }

        .cart-actions {
            border-top: 1px solid #F0EEE7;
            padding-top: 13px;
        }

        .quantity-form {
            gap: 9px;
        }

        .quantity-form label {
            color: #85877D;
            font-size: 12px;
        }

        .quantity-input {
            width: 65px;
            padding: 9px;
            border-radius: 9px;
            border: 1px solid #E5E2D9;
            background: #FFF9EF;
            color: #293321;
        }

        .quantity-input:focus {
            border-color: #5D7B3D;
        }

        .btn-update {
            background: #5D7B3D;
            color: #FFFFFF;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 11px;
            transition: .2s ease;
        }

        .btn-update:hover {
            background: #48632E;
        }

        .btn-delete {
            color: #D65B79;
            padding: 8px 0;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-delete:hover {
            color: #B83255;
        }

        .summary {
            background: #FFFFFF;
            border: 1px solid #EEE9DE;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 7px 25px rgba(41,51,33,.05);
        }

        .summary h2 {
            color: #293321;
            font-size: 18px;
            font-weight: 800;
            padding-bottom: 17px;
            border-bottom: 1px solid #F0EEE7;
        }

        .summary-row {
            color: #85877D;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .summary-row span:last-child {
            color: #514F46;
            font-weight: 600;
        }

        .summary-total {
            border-top: 1px dashed #DDD8CC;
            padding-top: 19px;
            margin-top: 20px;
            color: #293321;
            font-size: 14px;
        }

        .summary-total span:last-child {
            color: #5D7B3D;
            font-size: 18px;
            font-weight: 800;
        }

        .btn-checkout {
            background: #5D7B3D;
            color: #FFFFFF;
            padding: 15px;
            border-radius: 11px;
            font-size: 13px;
            transition: .2s ease;
        }

        .btn-checkout:disabled {
            background: #AAB99B;
            color: #FFFFFF;
            opacity: .75 !important;
            cursor: not-allowed !important;
        }

        .btn-shopping {
            color: #5D7B3D;
            font-size: 12px;
            font-weight: 700;
        }

        .empty-cart {
            background: #FFFFFF;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 85px 20px;
            box-shadow: 0 5px 20px rgba(41,51,33,.04);
        }

        .empty-cart i {
            color: #5D7B3D;
        }

        .empty-cart h2 {
            color: #293321;
            font-size: 21px;
        }

        .empty-cart p {
            color: #85877D;
            font-size: 13px;
            line-height: 1.8;
        }

        .empty-cart a {
            background: #5D7B3D;
            color: #FFFFFF;
            padding: 13px 27px;
            border-radius: 10px;
            transition: .2s ease;
        }

        .empty-cart a:hover {
            background: #48632E;
        }

        footer {
            background: #FFFFFF;
            border-top: 1px solid #EEE9DE;
            padding: 28px 6% 22px;
        }

        .footer-bottom {
            color: #85877D;
            font-size: 11px;
        }

        @media(max-width: 900px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary {
                position: static;
            }
        }

        @media(max-width: 600px) {
            .cart-container {
                padding: 35px 5% 55px;
            }

            .page-heading h1 {
                font-size: 27px;
            }

            .cart-item {
                grid-template-columns: 95px minmax(0, 1fr);
                gap: 13px;
                padding: 13px;
            }

            .cart-image {
                width: 95px;
                height: 95px;
            }

            .cart-info h3 {
                font-size: 13px;
            }

            .cart-price {
                font-size: 14px;
            }

            .cart-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .quantity-form {
                flex-wrap: wrap;
            }

            .summary {
                padding: 20px;
            }
        }

    
        /* NAVBAR HIJAU */
        .header {
            background: #5D7B3D;
            border-bottom: none;
        }

        .logo span {
            color: #FFFFFF;
        }

        .search-box {
            background: #FFFFFF;
            border: 1px solid #E8E8E0;
        }

        .search-box i {
            color: #5D7B3D;
        }

        .search-box input {
            color: #293321;
        }

        .header-actions,
        .header-actions a {
            color: #FFFFFF;
        }

        .btn-login {
            background: #FFFFFF;
            color: #5D7B3D;
            border: 1px solid #FFFFFF;
        }

        .nav-links {
            background: #5D7B3D;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #FFFFFF;
        }

        .nav-links a {
            color: #FFFFFF;
        }

        .nav-links a:hover {
            color: #F6C94D;
        }

    
    /* PILIH PRODUK KERANJANG */
    .cart-select {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        cursor: pointer;
    }

    .cart-select input,
    .select-all input {
        width: 19px;
        height: 19px;
        accent-color: #5D7B3D;
        cursor: pointer;
    }

    .select-all {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        color: #293321;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .cart-item {
        gap: 14px;
    }

    .btn-checkout:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

/* ===== FULL SCREEN CART LAYOUT ===== */
.cart-container {
    width: 100% !important;
    max-width: none !important;
    min-height: calc(100vh - 80px);
    margin: 0 !important;
    padding: 48px clamp(24px, 4vw, 65px) 80px !important;
    box-sizing: border-box;
}

.cart-layout {
    width: 100%;
    max-width: none;
    grid-template-columns: minmax(0, 1fr) 380px !important;
    gap: 32px !important;
    align-items: start;
}

.cart-list {
    width: 100%;
    min-width: 0;
}

.cart-item {
    width: 100%;
    box-sizing: border-box;
}

.summary {
    width: 100%;
    box-sizing: border-box;
}

@media (max-width: 900px) {
    .cart-container {
        padding: 35px 5% 55px !important;
    }

    .cart-layout {
        grid-template-columns: 1fr !important;
    }
}
/* ===== KERANJANG BERDASARKAN TOKO ===== */
.cart-container {
    width: 100% !important;
    max-width: none !important;
    min-height: calc(100vh - 80px);
    margin: 0 !important;
    padding: 42px clamp(22px, 4vw, 65px) 75px !important;
    box-sizing: border-box;
}

.cart-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) 370px !important;
    align-items: start !important;
    gap: 28px !important;
    width: 100%;
}

.cart-list {
    display: flex;
    flex-direction: column;
    gap: 18px !important;
    min-width: 0;
    width: 100%;
}

.cart-store-group {
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #EEE9DE;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(41,51,33,.035);
}

.store-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px 22px;
    border-bottom: 1px solid #F0EDE5;
    background: #FFFEFA;
}

.store-logo {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #EEE9DE;
    flex-shrink: 0;
}

.store-logo-placeholder {
    display: grid;
    place-items: center;
    background: #EDF2E7;
    color: #5D7B3D;
    font-size: 17px;
}

.store-heading-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.store-label {
    font-size: 9px;
    letter-spacing: 1.5px;
    font-weight: 800;
    color: #929487;
}

.store-heading-info strong {
    font-size: 15px;
    color: #293321;
    font-weight: 800;
}

.official-store {
    margin-left: auto;
    background: #EDF4E7;
    color: #5D7B3D;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.store-products {
    display: flex;
    flex-direction: column;
}

.store-products .cart-item {
    display: grid !important;
    grid-template-columns: 24px 125px minmax(0, 1fr) !important;
    align-items: center;
    gap: 17px !important;
    padding: 20px 22px !important;
    border: none !important;
    border-radius: 0 !important;
    border-bottom: 1px solid #F0EDE5 !important;
    box-shadow: none !important;
    transform: none !important;
    background: #FFFFFF;
}

.store-products .cart-item:last-child {
    border-bottom: none !important;
}

.store-products .cart-item:hover {
    background: #FFFEFA;
}

.store-products .cart-image {
    width: 125px !important;
    height: 125px !important;
    border-radius: 12px;
    overflow: hidden;
}

.store-products .cart-info {
    min-width: 0;
}

.store-products .cart-info h3 {
    font-size: 15px;
    line-height: 1.5;
}

.cart-select {
    display: flex;
    justify-content: center;
    align-items: center;
}

.cart-select input,
.select-all input {
    width: 19px;
    height: 19px;
    accent-color: #5D7B3D;
    cursor: pointer;
}

.summary {
    position: sticky !important;
    top: 25px;
    align-self: start !important;
    width: 100%;
    box-sizing: border-box;
    margin: 0 !important;
}

.select-all {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px 20px;
    background: #FFFFFF;
    border: 1px solid #EEE9DE;
    border-radius: 12px;
    color: #293321;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

@media(max-width: 900px) {
    .cart-layout {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .summary {
        position: static !important;
    }
}

@media(max-width: 600px) {
    .cart-container {
        padding: 30px 4% 50px !important;
    }

    .store-products .cart-item {
        grid-template-columns: 20px 90px minmax(0, 1fr) !important;
        gap: 10px !important;
        padding: 14px 10px !important;
    }

    .store-products .cart-image {
        width: 90px !important;
        height: 90px !important;
    }

    .store-heading {
        padding: 13px;
    }
}</style>
</head>

<body>

    <!-- HEADER -->

    <header class="header">
        <div class="top-header">

            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/logo-downstairs.png') }}" alt="Logo Downstairs">
                <span>downstairs</span>
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari furniture, dekorasi, atau toko..."
                >
            </form>

            <div class="header-actions">

                <a href="{{ route('cart.index') }}" class="cart-link">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-count">{{ $carts->sum('quantity') }}</span>
                </a>

                <span style="font-size:12px">
                    Hi, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-login" type="submit">Logout</button>
                </form>

            </div>
        </div>

        <nav class="nav-links">
            <a href="{{ route('products.index') }}">Semua Produk</a>
            <a href="{{ route('products.index') }}">Furniture</a>
            <a href="{{ route('products.index') }}">Dekorasi</a>
            <a href="{{ route('products.index') }}">Ruang Tamu</a>
            <a href="{{ route('products.index') }}">Ruang Makan</a>
            <a href="{{ route('products.index') }}">Penyimpanan</a>
        </nav>
    </header>


    <!-- CART CONTENT -->

    <main class="cart-container">

        <div class="page-heading">
            <div class="eyebrow">YOUR SHOPPING BAG</div>
            <h1>Keranjang Belanja</h1>
            <p>Periksa kembali produk pilihanmu sebelum melanjutkan belanja.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($carts->count() > 0)

            <div class="cart-layout">

                <!-- DAFTAR PRODUK -->

                <div class="cart-list">

    <label class="select-all">
        <input type="checkbox" id="selectAllCart" checked>
        <span>Pilih semua produk</span>
    </label>

                    @php
                        $cartGroups = $carts->groupBy(function ($cart) {
                            $sellerId = $cart->sellerProduct?->seller_id
                                ?? $cart->product?->seller_id;

                            return $sellerId ? 'seller-' . $sellerId : 'downstairs';
                        });
                    @endphp

                    @foreach($cartGroups as $groupKey => $storeCarts)
                        @php
                            $firstCart = $storeCarts->first();
                            $store = $firstCart->sellerProduct?->seller
                                ?? $firstCart->product?->seller;
                        @endphp

                        <section class="cart-store-group">
                            <div class="store-heading">
                                @if($store && $store->store_logo)
                                    <img
                                        src="{{ asset('storage/' . $store->store_logo) }}"
                                        alt="{{ $store->store_name ?? $store->name }}"
                                        class="store-logo"
                                    >
                                @else
                                    <div class="store-logo store-logo-placeholder">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                @endif

                                <div class="store-heading-info">
                                    <span class="store-label">TOKO</span>
                                    <strong>{{ $store ? ($store->store_name ?: $store->name) : 'Downstairs' }}</strong>
                                </div>

                                @if(!$store)
                                    <span class="official-store">Official Store</span>
                                @endif
                            </div>

                            <div class="store-products">
                                @foreach($storeCarts as $cart)

                        <div class="cart-item"
     data-unit-price="{{ $cart->sellerProduct ? $cart->sellerProduct->final_price : ($cart->product->price ?? 0) }}"
     data-quantity="{{ $cart->quantity }}">

    <label class="cart-select">
        <input
            type="checkbox"
            class="cart-checkbox"
            name="cart_ids[]"
            value="{{ $cart->id }}"
            form="checkoutSelectionForm"
            checked
        >
        <span></span>
    </label>

                            <div class="cart-image">

                                @if($cart->product && $cart->product->image)
                                    <img
                                        src="{{ asset('storage/' . $cart->product->image) }}"
                                        alt="{{ $cart->product->name }}"
                                    >
                                @else
                                    <div class="image-placeholder">
                                        <i class="fa-solid fa-couch"></i>
                                    </div>
                                @endif

                            </div>

                            <div class="cart-info">

                                <div>
                                    <h3>
                                        {{ $cart->product->name ?? 'Produk tidak tersedia' }}
                                    </h3>

                                    @if($cart->product)
                                        <div class="cart-price">
                                            Rp {{ number_format($cart->sellerProduct ? $cart->sellerProduct->final_price : $cart->product->price, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="cart-actions">

                                    <form
                                        action="{{ route('cart.update', $cart->id) }}"
                                        method="POST"
                                        class="quantity-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <label>Jumlah</label>

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $cart->quantity }}"
                                            min="1"
                                            class="quantity-input"
                                            required
                                        >

                                        <button type="submit" class="btn-update">
                                            Update
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('cart.destroy', $cart->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                                                    @endforeach
                            </div>
                        </section>
                    @endforeach

                </div>

                


                <!-- RINGKASAN BELANJA -->

                <aside class="summary">

    <h2>Ringkasan Belanja</h2>

    <div class="summary-row">
        <span>Produk Dipilih</span>
        <span id="selectedItemCount">{{ $carts->sum('quantity') }} item</span>
    </div>

    <div class="summary-row summary-total">
        <span>Total Belanja</span>
        <span id="selectedTotal">
            Rp {{ number_format($total, 0, ',', '.') }}
        </span>
    </div>

    <form
        id="checkoutSelectionForm"
        action="{{ route('checkout.select-items') }}"
        method="POST"
    >
        @csrf

        <button type="submit" class="btn-checkout" id="checkoutButton">
            <i class="fa-solid fa-lock"></i>
            Lanjut ke Checkout
        </button>
    </form>

    <a href="{{ route('products.index') }}" class="btn-shopping">
        <i class="fa-solid fa-arrow-left"></i>
        Lanjut Belanja
    </a>

</aside>

            </div>

        @else

            <div class="empty-cart">

                <i class="fa-solid fa-cart-shopping"></i>

                <h2>Keranjang Kamu Masih Kosong</h2>

                <p>
                    Sepertinya kamu belum menambahkan produk ke keranjang.
                    Yuk, temukan furniture favoritmu!
                </p>

                <a href="{{ route('products.index') }}">
                    Mulai Belanja
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        @endif

    </main>


    <!-- FOOTER -->

    <footer>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Downstairs. All rights reserved.</p>
            <p>Made with love for your home.</p>
        </div>
    </footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = Array.from(document.querySelectorAll('.cart-checkbox'));
    const selectAll = document.getElementById('selectAllCart');
    const totalElement = document.getElementById('selectedTotal');
    const countElement = document.getElementById('selectedItemCount');
    const checkoutButton = document.getElementById('checkoutButton');

    function updateSelection() {
        let total = 0;
        let quantity = 0;
        let selectedCount = 0;

        checkboxes.forEach(function (checkbox) {
            const item = checkbox.closest('.cart-item');

            if (checkbox.checked && item) {
                const price = Number(item.dataset.unitPrice || 0);
                const qty = Number(item.dataset.quantity || 0);

                total += price * qty;
                quantity += qty;
                selectedCount++;
            }
        });

        totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        countElement.textContent = quantity + ' item';

        checkoutButton.disabled = selectedCount === 0;

        if (selectAll) {
            selectAll.checked = selectedCount === checkboxes.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
        }
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelection);
    });

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });

            updateSelection();
        });
    }

    updateSelection();
});
</script>
</body>
</html>
