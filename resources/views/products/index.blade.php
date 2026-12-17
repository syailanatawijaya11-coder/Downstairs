<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568D;
            --blue: #A7C7E4;
            --soft-pink: #F29BB9;
            --yellow: #F6C94D;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #85877D;
            --border: #EEE9DE;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font-family: inherit;
        }

        /* NAVBAR */
        .navbar {
            background: var(--green);
            width: 100%; padding: 16px 5%;
            display: flex;
            align-items: center;
            gap: 25px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .brand {
            color: white;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1.5px;
            white-space: nowrap;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 500;
            text-align: center;
        }

        .header-search {
            flex: 1;
            max-width: none;
            display: flex;
            background: white;
            border-radius: 9px;
            padding: 5px;
        }

        .header-search input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 10px 13px;
            font-size: 12px;
        }

        .header-search button {
            border: none;
            background: var(--yellow);
            color: var(--dark);
            padding: 0 22px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 22px;
            color: white;
            font-size: 20px;
        }

        .navbar-actions a:hover {
            color: var(--yellow);
        }

        /* MAIN LAYOUT */
        .shop-container {
            max-width: 1450px;
            margin: 30px auto;
            padding: 0 5%;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: var(--green);
        }

        .shop-layout {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        /* CATEGORY */
        .category-card,
        .products-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .category-card {
            background: var(--blue);
            border-color: var(--blue);
        }

        .category-heading {
            padding: 19px 20px;
            border-bottom: 1px solid rgba(41,51,33,.12);
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
        }

        .category-menu a {
            color: var(--dark);
        }

        .category-menu a:hover {
            color: var(--pink);
            background: rgba(255,255,255,.55);
        }

        .category-menu a.active {
            color: var(--pink);
            background: white;
            border-left-color: var(--pink);
            font-weight: 700;
        }

        .category-menu {
            padding: 10px 0;
        }

        .category-menu a {
            display: block;
            padding: 11px 20px;
            font-size: 11px;
            color: #55594F;
            border-left: 3px solid transparent;
            transition: .2s;
        }

        .category-menu a:hover {
            color: var(--pink);
            background: #FFF5F8;
        }

        .category-menu a.active {
            color: var(--pink);
            background: #FFF0F5;
            border-left-color: var(--pink);
            font-weight: 700;
        }

        /* PRODUCTS */
        .products-card {
            padding: 22px;
        }

        .products-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .products-heading h1 {
            color: var(--green);
            font-size: 20px;
            font-weight: 700;
        }

        .products-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .filter-row {
            background: #F8F5EC !important;
            border-radius: 8px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .product-count {
            color: var(--muted);
            font-size: 10px;
        }

        .sort-form select {
            background: white;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 9px 12px;
            color: var(--dark);
            font-size: 10px;
            outline: none;
            cursor: pointer;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .product-card {
            display: block;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            transition: .2s;
        }

        .product-card:hover {
            border-color: var(--pink);
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(228,86,141,.10);
        }

        .product-image {
            height: 175px;
            position: relative;
            overflow: hidden;
            background: #F0F3EB;
        }

        .product-card:nth-child(3n+2) .product-image {
            background: #FCEEF3;
        }

        .product-card:nth-child(3n+3) .product-image {
            background: #EDF4FA;
        }

        .product-card {
            position: relative;
        }

        .product-card-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .wishlist-card-form {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 5;
        }

        .wishlist-card-button {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 50%;
            background: #FFF9EF;
            color: #E4568D;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
            text-decoration: none;
        }

        .wishlist-card-button:hover {
            background: #E4568D;
            color: white;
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
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #8CA6BB;
            font-size: 38px;
        }

        .sale-label {
            position: absolute;
            top: 9px;
            left: 9px;
            background: var(--pink);
            color: white;
            padding: 5px 9px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
        }

        .product-info {
            padding: 12px;
        }

        .product-category {
            color: var(--muted);
            font-size: 9px;
        }

        .product-info h3 {
            font-size: 11px;
            font-weight: 600;
            line-height: 1.6;
            margin: 6px 0 10px;
            min-height: 36px;
        }

        .product-price {
            color: var(--pink);
            font-size: 13px;
            font-weight: 700;
        }

        .old-price {
            display: block;
            color: #A2A398;
            font-size: 9px;
            font-weight: 400;
            text-decoration: line-through;
            margin-top: 2px;
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5px;
            margin-top: 11px;
            padding-top: 9px;
            border-top: 1px solid #F0EFE9;
            color: var(--muted);
            font-size: 9px;
        }

        .detail-label {
            color: var(--green);
            font-weight: 600;
        }

        .empty-products {
            grid-column: 1 / -1;
            padding: 55px 20px;
            text-align: center;
            color: var(--muted);
            background: #F8FBFD;
            border: 1px dashed var(--blue);
            border-radius: 10px;
        }

        .empty-products i {
            font-size: 35px;
            color: var(--blue);
            margin-bottom: 12px;
        }

        .empty-products h3 {
            font-size: 15px;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .empty-products p {
            font-size: 10px;
        }

        .empty-products a {
            display: inline-block;
            margin-top: 15px;
            padding: 9px 17px;
            background: var(--yellow);
            border-radius: 7px;
            font-size: 10px;
            font-weight: 600;
        }

        .pagination-wrapper {
            margin-top: 25px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: var(--muted);
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            
                gap: 20px;
            
position: sticky;
top: 0;
z-index: 1000;
margin-top: 0 !important;
        }

        @media(max-width: 750px) {
            
                padding: 13px 4%;
                flex-wrap: wrap;
                gap: 12px;
            
position: sticky;
top: 0;
z-index: 1000;
margin-top: 0 !important;

            .brand {
                font-size: 23px;
            }

            .navbar-actions {
                margin-left: auto;
                gap: 17px;
            }

            .header-search {
                order: 3;
                flex-basis: 100%;
                max-width: none;
            }

            .shop-container {
                padding: 0 4%;
                margin-top: 20px;
            }

            .shop-layout {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .category-menu {
                display: flex;
                overflow-x: auto;
                padding: 5px 10px;
            }

            .category-menu a {
                flex-shrink: 0;
                white-space: nowrap;
                border-left: none;
                border-bottom: 3px solid transparent;
                padding: 10px 12px;
            }

            .category-menu a.active {
                border-left: none;
                border-bottom-color: var(--pink);
            }

            .category-heading {
                padding: 13px 15px;
            }

            .products-card {
                padding: 15px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image {
                height: 155px;
            }
        }

        @media(max-width: 380px) {
            .product-image {
                height: 125px;
            }

            .product-info {
                padding: 9px;
            }
        }
    
        /* PREMIUM DOWNSTAIRS DESIGN */

        body {
            background: #F8F5EC !important;
        }

        
            padding: 19px 5%;
            gap: 30px;
            box-shadow: 0 5px 20px rgba(41,51,33,.16);
        
position: sticky;
top: 0;
z-index: 1000;
margin-top: 0 !important;

        .brand {
            font-size: 30px;
            letter-spacing: -1.8px;
        }

        .brand small {
            font-size: 9px;
            letter-spacing: 3.5px;
        }

        .header-search {
            max-width: none;
            flex: 1;
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 12px;
            padding: 5px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .header-search input {
            padding: 12px 15px;
            font-size: 12px;
        }

        .header-search button {
            min-width: 48px;
            border-radius: 9px;
            transition: .2s;
        }

        .header-search button:hover {
            background: var(--pink);
            color: white;
        }

        .navbar-actions {
            margin-left: auto;
            gap: 17px;
            flex-shrink: 0;
        }

        .navbar-actions a {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 13px;
            background: rgba(255,255,255,.12);
            transition: .25s;
        }

        .navbar-actions a:hover {
            background: var(--yellow);
            color: var(--dark);
            transform: translateY(-3px);
        }

        .shop-container {
            margin-top: 38px;
            margin-bottom: 45px;
        }

        .breadcrumb {
            margin-bottom: 25px;
            font-size: 11px;
        }

        .category-card {
            border: none;
            border-radius: 16px;
            background: linear-gradient(145deg, #A7C7E4, #D9E8F4);
            box-shadow: 0 7px 22px rgba(70,111,145,.10);
            overflow: hidden;
        }

        .category-heading {
            padding: 22px 20px 17px;
            font-size: 14px;
            letter-spacing: .2px;
            border-bottom: 1px solid rgba(41,51,33,.12);
        }

        .category-menu {
            padding: 12px;
        }

        .category-menu a {
            margin-bottom: 5px;
            padding: 12px 13px;
            border-radius: 9px;
            font-size: 11px;
            border: none;
            transition: .2s;
        }

        .category-menu a:hover {
            padding-left: 18px;
            background: rgba(255,255,255,.65);
            color: var(--green);
        }

        .category-menu a.active {
            background: white;
            color: var(--pink);
            box-shadow: 0 3px 10px rgba(41,51,33,.07);
            border: none;
        }

        .products-card {
            padding: 26px;
            border: 1px solid #EAE6DC;
            border-radius: 16px;
            box-shadow: 0 7px 25px rgba(41,51,33,.045);
        }

        .products-heading {
            padding-bottom: 19px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .products-heading h1 {
            font-size: 23px;
            letter-spacing: -.5px;
        }

        .products-heading p {
            font-size: 11px;
            color: #929489;
        }

        .filter-row {
            background: #FAF9F5;
            border: 1px solid #F0EDE5;
            border-radius: 10px;
            padding: 13px 15px;
        }

        .sort-form select {
            padding: 10px 14px;
            border-radius: 8px;
            border-color: #E5DED1;
            transition: .2s;
        }

        .sort-form select:focus {
            border-color: var(--pink);
        }

        .product-grid {
            gap: 19px;
        }

        .product-card {
            border: 1px solid #EEEAE2;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(41,51,33,.035);
        }

        .product-card:hover {
            transform: translateY(-6px);
            border-color: var(--soft-pink);
            box-shadow: 0 12px 25px rgba(41,51,33,.10);
        }

        .product-image {
            height: 190px;
        }

        .product-card {
            position: relative;
        }

        .product-card-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .wishlist-card-form {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 5;
        }

        .wishlist-card-button {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 50%;
            background: #FFF9EF;
            color: #E4568D;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
            text-decoration: none;
        }

        .wishlist-card-button:hover {
            background: #E4568D;
            color: white;
        }
        .product-image img {
            transition: transform .5s;
        }

        .sale-label {
            background: var(--pink);
            border-radius: 5px;
            padding: 6px 10px;
            letter-spacing: .5px;
        }

        .product-info {
            padding: 15px;
        }

        .product-category {
            color: var(--pink);
            font-size: 9px;
            letter-spacing: .5px;
            font-weight: 600;
        }

        .product-info h3 {
            font-size: 12px;
            line-height: 1.65;
            margin: 8px 0 12px;
        }

        .product-price {
            font-size: 15px;
            color: var(--green);
        }

        .product-bottom {
            margin-top: 14px;
            padding-top: 12px;
            font-size: 9px;
        }

        .detail-label {
            background: #FFF4D5;
            color: #80631D;
            padding: 6px 9px;
            border-radius: 6px;
            transition: .2s;
        }

        .product-card:hover .detail-label {
            background: var(--yellow);
        }

        .empty-products {
            border-radius: 13px;
        }

        .pagination-wrapper {
            padding-top: 10px;
        }

        .footer {
            padding: 30px 10px;
            border-top: 1px solid var(--border);
            margin-top: 25px;
        }

        @media(max-width: 750px) {
            
                gap: 12px;
                padding: 14px 4%;
            
position: sticky;
top: 0;
z-index: 1000;
margin-top: 0 !important;

            .navbar-actions {
                gap: 9px;
            }

            .navbar-actions a {
                width: 37px;
                height: 37px;
            }

            .shop-container {
                margin-top: 22px;
            }

            .products-card {
                padding: 16px;
            }

            .products-heading h1 {
                font-size: 19px;
            }

            .product-grid {
                gap: 12px;
            }

            .product-image {
                height: 155px;
            }
        }

        /* END PREMIUM DOWNSTAIRS DESIGN */
    


/* FULL WIDTH SHOP LAYOUT */
.shop-layout {
    width: 100%;
    max-width: none;
    margin: 24px 0;
    padding: 0 32px;
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 24px;
    align-items: start;
    box-sizing: border-box;
}

.category-card {
    width: 100%;
    margin: 0;
}

.products-card {
    width: 100%;
    min-width: 0;
    margin: 0;
}

.products-grid {
    width: 100%;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 22px;
}

@media (min-width: 1500px) {
    .products-grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .shop-layout {
        grid-template-columns: 230px minmax(0, 1fr);
        padding: 0 18px;
        gap: 16px;
    }

    .products-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .shop-layout {
        grid-template-columns: 1fr;
        padding: 0 14px;
    }

    .products-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* TRUE FULL WIDTH SHOP CONTAINER */
.shop-container {
    width: 100% !important;
    max-width: none !important;
    margin: 30px 0 45px !important;
    padding: 0 24px !important;
    box-sizing: border-box;
}

.shop-layout {
    width: 100% !important;
    max-width: none !important;
    grid-template-columns: 300px minmax(0, 1fr) !important;
    gap: 24px !important;
    padding: 0 !important;
    margin: 24px 0 !important;
    box-sizing: border-box;
}

.category-card,
.products-card {
    width: 100% !important;
    min-width: 0;
}

.products-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
}

@media (min-width: 1500px) {
    .products-grid {
        grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 750px) {
    .shop-container {
        padding: 0 14px !important;
    }

    .shop-layout {
        grid-template-columns: 1fr !important;
    }
}

/* PRODUCT SORTING TOOLBAR */
.sorting-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    width: 100%;
    padding: 15px 0;
}

.sorting-label {
    color: #293321;
    font-size: 12px;
    font-weight: 700;
    margin-right: 3px;
}

.sort-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 15px;
    border: 1px solid #E8E5DC;
    border-radius: 8px;
    background: #fff;
    color: #555B4D;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    transition: .2s ease;
}

.sort-chip:hover {
    border-color: #5D7B3D;
    color: #5D7B3D;
}

.sort-chip.active {
    background: #5D7B3D;
    border-color: #5D7B3D;
    color: white;
}

.sorting-divider {
    height: 25px;
    width: 1px;
    background: #E5E1D7;
    margin: 0 7px;
}

@media (max-width: 750px) {
    .sorting-toolbar {
        gap: 7px;
    }

    .sort-chip {
        padding: 9px 11px;
        font-size: 10px;
    }

    .sorting-divider {
        display: none;
    }
}




/* SORTING TOOLBAR BLUE ONLY */
.filter-row {
    background: #A7C7E4 !important;
    border: 1px solid #91B7D8 !important;
    border-radius: 10px !important;
    padding: 14px 16px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.sorting-toolbar {
    display: flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
    gap: 10px !important;
    padding: 0 !important;
}

.sorting-label {
    color: #293321 !important;
    font-weight: 700 !important;
    white-space: nowrap;
}

.sort-chip {
    flex: 1 1 0 !important;
    text-align: center !important;
    white-space: nowrap;
    background: #FFFFFF !important;
    color: #293321 !important;
    border-radius: 8px !important;
    padding: 11px 8px !important;
}

.sort-chip.active {
    background: #5D7B3D !important;
    color: #FFFFFF !important;
}


/* DOWNSTAIRS CATALOG UPDATE */
.products-heading h1,
.product-price,
.detail-label {
    color: #5D7B3D;
}

.sort-chip.active {
    background: #5D7B3D !important;
    border-color: #5D7B3D !important;
}

.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 5px;
    margin-top: 9px;
    font-size: 9px;
    color: #82756F;
}

.rating-info {
    color: #8A6418;
    font-weight: 600;
}

.rating-info i {
    color: #E5AD32;
}

.sold-info {
    color: #82756F;
}

.sale-label {
    background: #5D7B3D;
}

@media(max-width: 400px) {
    .product-meta {
        font-size: 8px;
    }
}

body, .shop-container { background: var(--cream) !important; }
</style>
</head>

<body style="margin:0; padding:0;">

<header class="navbar">

    <a href="{{ route('home') }}" class="brand">
        downstairs
        <small>HOME & LIVING</small>
    </a>

    <form action="{{ route('products.index') }}" method="GET" class="header-search">

        @if(request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif

        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari furniture dan dekorasi..."
        >

        <button type="submit" aria-label="Cari produk">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

    <div class="navbar-actions">
        <a href="{{ route('customer.wishlist.index') }}" title="Produk yang Disuka">
            <i class="fa-solid fa-heart"></i>
        </a>

        <a href="{{ route('cart.index') }}" title="Keranjang">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>

        <a href="{{ route('customer.profile') }}" title="Akun Saya">
            <i class="fa-solid fa-user"></i>
        </a>
    </div>

</header>

<main class="shop-container">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        / Shop
        @if(request('kategori'))
            / {{ optional($categories->firstWhere('slug', request('kategori')))->name ?? 'Kategori' }}
        @endif
    </div>

    <div class="shop-layout">

        <aside class="category-card">

            <div class="category-heading">
                Explore Categories
            </div>

            <nav class="category-menu">

                <a href="{{ route('products.index') }}"
                   class="{{ !request('kategori') ? 'active' : '' }}">
                    Semua Produk
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['kategori' => $category->slug]) }}"
                       class="{{ request('kategori') === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach

            </nav>

        </aside>

        <section class="products-card">

            <div class="products-heading">
                <div>
                    <h1>
                        @if(request('kategori'))
                            {{ optional($categories->firstWhere('slug', request('kategori')))->name ?? 'All Products' }}
                        @else
                            All Products
                        @endif
                    </h1>

                    <p>Temukan furniture dan dekorasi untuk rumahmu.</p>
                </div>
            </div>

            <div class="filter-row">
    <div class="sorting-toolbar">
        <span class="sorting-label">Urutkan</span>

        <a href="{{ route('products.index', array_merge(request()->except('page', 'sort'), ['sort' => 'popular'])) }}"
           class="sort-chip {{ request('sort', 'popular') === 'popular' ? 'active' : '' }}">
            Populer
        </a>

        <a href="{{ route('products.index', array_merge(request()->except('page', 'sort'), ['sort' => 'latest'])) }}"
           class="sort-chip {{ request('sort') === 'latest' ? 'active' : '' }}">
            Terbaru
        </a>

        <a href="{{ route('products.index', array_merge(request()->except('page', 'sort'), ['sort' => 'bestseller'])) }}"
           class="sort-chip {{ request('sort') === 'bestseller' ? 'active' : '' }}">
            Terlaris
        </a>

        <span class="sorting-divider"></span>
        <span class="sorting-label">Harga</span>

        <a href="{{ route('products.index', array_merge(request()->except('page', 'sort'), ['sort' => 'price_low'])) }}"
           class="sort-chip {{ request('sort') === 'price_low' ? 'active' : '' }}">
            Harga Terendah-Termahal
        </a>

        <a href="{{ route('products.index', array_merge(request()->except('page', 'sort'), ['sort' => 'price_high'])) }}"
           class="sort-chip {{ request('sort') === 'price_high' ? 'active' : '' }}">
            Harga Termahal-Terendah
        </a>
    </div>
</div>

<div class="product-grid">

                @forelse($products as $product)

                    <div class="product-card">

                        <a href="{{ route('products.show', $product->slug) }}" class="product-card-link">

                        <div class="product-image">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="product-placeholder">
                                    <i class="fa-solid fa-couch"></i>
                                </div>
                            @endif

                            @if($product->price > 0 && $product->sale_price > 0 && $product->sale_price < $product->price)
                                <span class="sale-label">SALE</span>
                            @endif

                        </div>

                        <div class="product-info">

                            <span class="product-category">
                                {{ $product->category->name ?? 'Home & Living' }}
                            </span>

                            <h3>{{ $product->name }}</h3>

                            <div class="product-price">

                                @if($product->price > 0 && $product->sale_price > 0 && $product->sale_price < $product->price)
                                    Rp {{ number_format($product->sale_price, 0, ',', '.') }}

                                    <span class="old-price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                @else
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                @endif

                            </div>

                            <div class="product-meta">
                                <span class="rating-info">
                                    <i class="fa-solid fa-star"></i>
                                    @if(($product->reviews_count ?? 0) > 0)
                                        {{ number_format((float) $product->reviews_avg_rating, 1, ',', '.') }}
                                    @else
                                        Belum ada rating
                                    @endif
                                </span>
                                <span class="sold-info">
                                    Terjual {{ number_format((int) ($product->sold_quantity ?? 0), 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="product-bottom">
                                <span>Stok: {{ $product->stock }}</span>
                                <span class="detail-label">Lihat Detail</span>
                            </div>

                        </div>

                        </a>

                        @auth
                            <form action="{{ route('customer.wishlist.toggle', $product->id) }}" method="POST" class="wishlist-card-form">
                                @csrf
                                <button type="submit" class="wishlist-card-button" title="Suka produk">
                                    <i class="{{ in_array($product->id, $wishlistProductIds ?? []) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="wishlist-card-button" title="Login untuk menyukai produk">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        @endauth

                    </div>

                @empty

                    <div class="empty-products">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>Produk Belum Tersedia</h3>
                        <p>Belum ada produk dalam kategori atau pencarian ini.</p>

                        <a href="{{ route('products.index') }}">
                            Lihat Semua Produk
                        </a>
                    </div>

                @endforelse

            </div>

            <div class="pagination-wrapper">
                {{ $products->appends(request()->query())->links() }}
            </div>

        </section>

    </div>

    <footer class="footer">
        Â© {{ date('Y') }} Downstairs. Made with love for your home.
    </footer>

</main>

</body>
</html>














