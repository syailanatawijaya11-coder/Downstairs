<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\SellerProduct;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // MENAMPILKAN KERANJANG
    public function index()
    {
        $carts = Cart::with([
            'product.seller',
            'sellerProduct.seller',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $total = $carts->sum(function ($cart) {
            $price = $cart->sellerProduct
                ? $cart->sellerProduct->final_price
                : $cart->product->price;

            return $price * $cart->quantity;
        });

        return view('customer.cart.index', compact(
            'carts',
            'total'
        ));
    }

    // MENAMBAHKAN PRODUK KE KERANJANG
    public function store(Request $request, $productId)
    {
        $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
            'seller_product_id' => [
                'nullable',
                'integer',
                'exists:seller_products,id',
            ],
        ]);

        $product = Product::findOrFail($productId);

        $quantity = $request->input('quantity', 1);

        $sellerProduct = null;

        // Jika pelanggan memilih produk dari reseller
        if ($request->filled('seller_product_id')) {
            $sellerProduct = SellerProduct::where(
                'id',
                $request->seller_product_id
            )
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->firstOrFail();
        }

        // Mencari produk yang sama dari penjual yang sama
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('seller_product_id', $sellerProduct?->id)
            ->first();

        if ($cart) {
            $cart->increment('quantity', $quantity);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'seller_product_id' => $sellerProduct?->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Produk berhasil ditambahkan ke keranjang.'
        );
    }

    // MENGUBAH JUMLAH PRODUK
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->findOrFail($id);

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return redirect()->back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    // MENGHAPUS PRODUK DARI KERANJANG
    public function destroy($id)
    {
        $cart = Cart::where('user_id', auth()->id())
            ->findOrFail($id);

        $cart->delete();

        return redirect()->back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
    // MENYIMPAN PILIHAN PRODUK UNTUK CHECKOUT
    public function selectItems(Request $request)
    {
        $validated = $request->validate([
            'cart_ids' => ['required', 'array', 'min:1'],
            'cart_ids.*' => ['required', 'integer', 'distinct', 'exists:carts,id'],
        ]);

        $cartIds = Cart::where('user_id', auth()->id())
            ->whereIn('id', $validated['cart_ids'])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($cartIds) !== count($validated['cart_ids'])) {
            return redirect()->route('cart.index')
                ->with('error', 'Pilihan produk tidak valid.');
        }

        session()->forget('buy_now');
        session()->put('selected_cart_ids', $cartIds);

        return redirect()->route('checkout.index');
    }
}
