<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()
            ->wishlists()
            ->with('product.images')
            ->latest()
            ->get();

        return view('customer.wishlist.index', compact('wishlists'));
    }

    public function toggle($productId)
    {
        $product = Product::where('status', 'active')
            ->findOrFail($productId);

        $wishlist = auth()->user()
            ->wishlists()
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with('success', 'Produk dihapus dari Wishlist.');
        }

        auth()->user()->wishlists()->create([
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke Wishlist.');
    }
}
