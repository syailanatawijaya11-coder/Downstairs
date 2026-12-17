<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withSum(['orderItems as sold_quantity' => function ($q) {
                $q->whereHas('order', function ($o) {
                    $o->where('status', 'completed')->where('payment_status', 'paid');
                });
            }], 'quantity')
            ->where('status', 'active');

        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Pengelompokan kategori
        $kategoriGroups = [
            'furniture' => [
                'sofa-armchair',
                'bed-mattresses',
                'baby-children-furniture',
                'tables-chairs-dining-furniture',
                'study-office-furniture',
                'outdoor-furniture',
            ],
            'dekorasi' => [
                'curtains-blinds',
                'plants-pots',
                'lighting-lamps-shades',
                'christmas-trees-decorations',
                'eid-mubarak-decorations',
            ],
            'living-room' => [
                'sofa-armchair',
                'curtains-blinds',
                'plants-pots',
                'lighting-lamps-shades',
            ],
            'kitchen-set' => [
                'kitchen-cabinets-appliances',
                'kitchenware-tableware',
            ],
            'dining-area' => [
                'tables-chairs-dining-furniture',
                'kitchenware-tableware',
            ],
            'penyimpanan' => [
                'bathroom-storage-accessories',
                'laundry-cleaning-accessories',
                'kitchen-cabinets-appliances',
            ],
        ];

        if ($request->filled('kategori')) {
            $kategori = $request->kategori;

            if (array_key_exists($kategori, $kategoriGroups)) {
                $slugs = $kategoriGroups[$kategori];

                $query->whereHas('category', function ($q) use ($slugs) {
                    $q->whereIn('slug', $slugs)
                        ->where('is_active', true);
                });
            } else {
                $query->whereHas('category', function ($q) use ($kategori) {
                    $q->where('slug', $kategori)
                        ->where('is_active', true);
                });
            }
        }

        // Pengurutan produk
        $sort = $request->get('sort', 'popular');

        switch ($sort) {
            case 'latest':
                $query->orderByDesc('created_at');
                break;

            case 'bestseller':
                $query->orderByDesc('sold_quantity')
                ->orderByDesc('created_at');
                break;

            case 'price_low':
                $query->orderByRaw("
                    CASE
                        WHEN is_flash_sale = 1
                            AND sale_price IS NOT NULL
                            AND sale_price > 0
                            AND sale_price < price
                            AND (
                                flash_sale_ends_at IS NULL
                                OR flash_sale_ends_at > NOW()
                            )
                        THEN sale_price
                        ELSE price
                    END ASC
                ");
                break;

            case 'price_high':
                $query->orderByRaw("
                    CASE
                        WHEN is_flash_sale = 1
                            AND sale_price IS NOT NULL
                            AND sale_price > 0
                            AND sale_price < price
                            AND (
                                flash_sale_ends_at IS NULL
                                OR flash_sale_ends_at > NOW()
                            )
                        THEN sale_price
                        ELSE price
                    END DESC
                ");
                break;

            case 'popular':
            default:
                $query->orderByDesc('view_count')
                    ->orderByDesc('created_at');
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $addresses = auth()->check()
            ? auth()->user()->addresses()
                ->orderByDesc('is_default')
                ->latest()
                ->get()
            : collect();

        $wishlistProductIds = auth()->check()
            ? auth()->user()->wishlists()->pluck('product_id')->toArray()
            : [];

        return view('products.index', compact(
            'products',
            'categories',
            'addresses',
            'wishlistProductIds'
        ));
    }

    public function show($slug)
{
    $product = Product::with([
        'category',
        'images',
        'seller',
        'reviews.user',
    ])
        ->withCount('reviews')
        ->withAvg('reviews', 'rating')
        ->withSum([
            'orderItems as sold_quantity' => function ($query) {
                $query->whereHas('order', function ($orderQuery) {
                    $orderQuery->where('status', 'completed')
                        ->where('payment_status', 'paid');
                });
            },
        ], 'quantity')
        ->where('slug', $slug)
        ->where('status', 'active')
        ->firstOrFail();

    $sellerProduct = null;

    if ($product->seller_id) {
        $sellerProduct = $product->sellerProducts()
            ->where('seller_id', $product->seller_id)
            ->where('is_active', true)
            ->first();
    }

    $eligibleOrders = collect();

    if (auth()->check()) {
        $eligibleOrders = \App\Models\Order::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->with('items')
            ->get()
            ->filter(function ($order) use ($product) {
                return !\App\Models\ProductReview::where('product_id', $product->id)
                    ->where('user_id', auth()->id())
                    ->where('order_id', $order->id)
                    ->exists();
            });
    }

    $otherSellerProducts = collect();

    if ($product->seller_id) {
        $otherSellerProducts = Product::with('images')
            ->where('seller_id', $product->seller_id)
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(8)
            ->get();
    }

    $product->increment('view_count');

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('products.show', compact(
        'product',
        'categories',
        'sellerProduct',
        'eligibleOrders',
        'otherSellerProducts'
    ));
}

}


