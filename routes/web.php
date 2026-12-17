
<?php

use Illuminate\Support\Facades\Route;

use App\Models\Product;
use App\Models\Category;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreFollowController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminResellerController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminCommissionController;
use App\Http\Controllers\ResellerDashboardController;
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\SellerCategoryController;
use App\Http\Controllers\SellerStoreProfileController;
use App\Http\Controllers\SellerAnalyticsController;
use App\Http\Controllers\PublicSellerStoreController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\RoomIdeaController;
use App\Http\Controllers\AdminRoomIdeaController;


// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    $featuredProducts = Product::with('category')
        ->where('status', 'active')
        ->latest()
        ->take(8)
        ->get();

    $flashSaleProducts = Product::with('category')
        ->where('status', 'active')
        ->where('is_flash_sale', true)
        ->whereNotNull('sale_price')
        ->where('sale_price', '>', 0)
        ->where(function ($query) {
            $query->whereNull('flash_sale_ends_at')
                ->orWhere('flash_sale_ends_at', '>', now());
        })
        ->latest()
        ->take(8)
        ->get();

    $bestSellerProducts = Product::with('category')
        ->select('products.*')
        ->join('order_items', 'products.id', '=', 'order_items.product_id')
        ->join('orders', 'order_items.order_id', '=', 'orders.id')
        ->where('products.status', 'active')
        ->where('orders.payment_status', 'paid')
        ->selectRaw('SUM(order_items.quantity) as total_sold')
        ->groupBy('products.id')
        ->orderByDesc('total_sold')
        ->take(8)
        ->get();

    // Jika belum ada transaksi, tampilkan produk aktif sementara
    if ($bestSellerProducts->isEmpty()) {
        $bestSellerProducts = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();
    }

    return view('welcome', compact(
        'categories',
        'featuredProducts',
        'flashSaleProducts',
        'bestSellerProducts'
    ));

})->name('home');

// =====================================================
// KATALOG PRODUK CUSTOMER
// =====================================================

// TOKO PUBLIK SELLER
Route::get('/seller/store/{id}', [PublicSellerStoreController::class, 'show'])
    ->name('seller.public-store');
    
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

// =====================================================
// =====================================================
// IDEAS & GUIDES CUSTOMER
// =====================================================

Route::get('/ideas-guides', [RoomIdeaController::class, 'index'])
    ->name('ideas.index');

Route::get('/ideas-guides/{slug}', [RoomIdeaController::class, 'show'])
    ->name('ideas.show');

// AUTHENTICATION
// =====================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/admin-panel/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin-panel/login', [AuthController::class, 'adminLogin'])
        ->name('admin.login.process');
});


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// =====================================================
// DASHBOARD ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');


    // KELOLA PRODUK ADMIN
    Route::prefix('admin/products')->name('admin.products.')->group(function () {

        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminProductController::class, 'destroy'])->name('destroy');

    });



    // KELOLA IDEAS & GUIDES
    Route::prefix('admin/ideas-guides')->name('admin.ideas.')->group(function () {
        Route::get('/', [AdminRoomIdeaController::class, 'index'])->name('index');
        Route::get('/create', [AdminRoomIdeaController::class, 'create'])->name('create');
        Route::post('/', [AdminRoomIdeaController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminRoomIdeaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminRoomIdeaController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminRoomIdeaController::class, 'destroy'])->name('destroy');
    });

    // KELOLA KATEGORI
    Route::prefix('admin/categories')->name('admin.categories.')->group(function () {

        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminCategoryController::class, 'destroy'])->name('destroy');

    });


    // KELOLA PESANAN
    Route::prefix('admin/orders')->name('admin.orders.')->group(function () {

        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminOrderController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('updateStatus');
        Route::patch('/{id}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('updatePaymentStatus');

    });


    // KELOLA CUSTOMER
    Route::prefix('admin/customers')->name('admin.customers.')->group(function () {

        Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminCustomerController::class, 'show'])->name('show');

    });


    // VERIFIKASI RESELLER
    Route::prefix('admin/resellers')->name('admin.resellers.')->group(function () {

        Route::get('/', [AdminResellerController::class, 'index'])
            ->name('index');

        Route::get('/{id}', [AdminResellerController::class, 'show'])
            ->name('show');

        Route::get('/{id}/ktp', [AdminResellerController::class, 'showKtp'])
            ->name('ktp');

        Route::patch('/{id}/verification', [AdminResellerController::class, 'updateStatus'])
            ->name('updateStatus');

    });


    // KELOLA PENGGUNA
    Route::prefix('admin/users')->name('admin.users.')->group(function () {

        Route::get('/', [AdminUserController::class, 'index'])
            ->name('index');

        Route::get('/{id}', [AdminUserController::class, 'show'])
            ->name('show');

        Route::patch('/{id}/role', [AdminResellerController::class, 'updateRole'])
            ->name('updateRole');

    });


    // KELOLA PEMBAYARAN
    Route::prefix('admin/payments')->name('admin.payments.')->group(function () {

        Route::get('/', [AdminPaymentController::class, 'index'])
            ->name('index');

    });


    // KELOLA KOMISI RESELLER
    Route::prefix('admin/commissions')->name('admin.commissions.')->group(function () {

        Route::get('/', [AdminCommissionController::class, 'index'])
            ->name('index');

        Route::patch('/{id}/status', [AdminCommissionController::class, 'updateStatus'])
            ->name('updateStatus');

    });

});

Route::middleware(['auth'])->group(function () {

    Route::get('/my-followed-stores', [StoreFollowController::class, 'index'])
        ->name('customer.followed-stores.index');

    Route::post('/seller/store/{id}/follow', [StoreFollowController::class, 'toggle'])
        ->name('seller.store.follow');
    // CHAT CUSTOMER DAN SELLER
    Route::get('/chat', [ChatController::class, 'customerIndex'])
        ->name('chat.index');

    Route::get('/seller/chats', [ChatController::class, 'sellerIndex'])
        ->name('seller.chats.index');

    Route::post('/chat/seller/{sellerId}', [ChatController::class, 'open'])
        ->name('chat.open');

    Route::get('/chat/{id}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::post('/chat/{id}/send', [ChatController::class, 'send'])
        ->name('chat.send');


    // DASHBOARD SELLER
    Route::get('/reseller/dashboard', [ResellerDashboardController::class, 'index'])
        ->name('reseller.dashboard');

    // KELOLA PESANAN SELLER
Route::get('/seller/orders', [SellerOrderController::class, 'index'])
    ->name('seller.orders.index');

Route::patch('/seller/orders/{itemId}/status', [SellerOrderController::class, 'updateStatus'])
    ->name('seller.orders.updateStatus');

// KATEGORI SELLER
Route::get('/seller/categories', [SellerCategoryController::class, 'index'])
    ->name('seller.categories.index');

// PROFIL TOKO SELLER
Route::get('/seller/store-profile', [SellerStoreProfileController::class, 'edit'])
    ->name('seller.store-profile.edit');

Route::put('/seller/store-profile', [SellerStoreProfileController::class, 'update'])
    ->name('seller.store-profile.update');

// KEUANGAN SELLER
Route::get('/seller/finance', [SellerAnalyticsController::class, 'finance'])
    ->name('seller.finance.index');

// PERFORMA TOKO SELLER
Route::get('/seller/performance', [SellerAnalyticsController::class, 'performance'])
    ->name('seller.performance.index');

    // KELOLA PRODUK SELLER
    Route::prefix('seller/products')->name('seller.products.')->group(function () {

        Route::get('/', [SellerProductController::class, 'index'])
            ->name('index');

        Route::get('/create', [SellerProductController::class, 'create'])
            ->name('create');

        Route::post('/', [SellerProductController::class, 'store'])
            ->name('store');

        Route::get('/{id}/edit', [SellerProductController::class, 'edit'])
            ->name('edit');

        Route::put('/{id}', [SellerProductController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [SellerProductController::class, 'destroy'])
            ->name('destroy');
    });

});


// =====================================================
// CUSTOMER
// =====================================================

Route::middleware('auth')->group(function () {

    // SELLER CENTER
Route::get('/seller/register', [AuthController::class, 'showSellerRegister'])
    ->name('seller.register');

Route::post('/seller/register', [AuthController::class, 'sellerRegister'])
    ->name('seller.register.process');
    // MY ORDER
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::view('/vouchers', 'customer.vouchers.index')
    ->name('customer.vouchers.index');


    // MY WISHLIST
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])
        ->name('customer.wishlist.index');

    Route::post('/wishlist/{productId}/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])
        ->name('customer.wishlist.toggle');

    Route::view('/notifications', 'customer.notifications.index')
    ->name('customer.notifications.index');

    // MY ACCOUNT - PROFIL
    Route::get('/profile', [CustomerProfileController::class, 'index'])
        ->name('customer.profile');

    Route::put('/profile', [CustomerProfileController::class, 'updateProfile'])
        ->name('customer.profile.update');

    Route::post('/profile/photo', [CustomerProfileController::class, 'updatePhoto'])
        ->name('customer.profile.photo');


    // MY ACCOUNT - ALAMAT
    Route::get('/profile/addresses', [CustomerProfileController::class, 'addresses'])
        ->name('customer.addresses');

    Route::post('/profile/address', [CustomerProfileController::class, 'storeAddress'])
        ->name('customer.address.store');

    Route::put('/profile/address/{id}', [CustomerProfileController::class, 'updateAddress'])
        ->name('customer.address.update');

    Route::delete('/profile/address/{id}', [CustomerProfileController::class, 'destroyAddress'])
        ->name('customer.address.destroy');

    Route::put('/profile/address/{id}/default', [CustomerProfileController::class, 'setDefaultAddress'])
        ->name('customer.address.default');


    // MY ACCOUNT - UBAH PASSWORD
    Route::get('/profile/password', [CustomerProfileController::class, 'editPassword'])
        ->name('customer.password');

    Route::put('/profile/password', [CustomerProfileController::class, 'updatePassword'])
        ->name('customer.password.update');


    // KERANJANG
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/{productId}', [CartController::class, 'store'])
        ->name('cart.store');

    Route::put('/cart/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');


    // PEMBELIAN LANGSUNG
    Route::post('/checkout/buy-now/{productId}', [CheckoutController::class, 'buyNow'])
        ->name('checkout.buy-now');
    Route::post('/checkout/select-items', [CartController::class, 'selectItems'])
        ->name('checkout.select-items');
    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

});

// ULASAN PRODUK
Route::middleware('auth')->post('/orders/{orderId}/products/{productId}/reviews', [ProductReviewController::class, 'store'])
    ->name('products.reviews.store');



