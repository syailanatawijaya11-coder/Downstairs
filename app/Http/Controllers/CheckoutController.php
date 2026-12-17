<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // MENAMPILKAN HALAMAN CHECKOUT
    public function index()
    {
        $buyNow = session('buy_now');

        if (is_array($buyNow)) {
            $product = Product::where('id', $buyNow['product_id'])
                ->where('status', 'active')
                ->first();

            if (!$product) {
                session()->forget('buy_now');
                session()->forget('selected_cart_ids');

                return redirect()->route('products.index')
                    ->with('error', 'Produk sudah tidak tersedia.');
            }

            $sellerProduct = null;

            if (!empty($buyNow['seller_product_id'])) {
                $sellerProduct = SellerProduct::where('id', $buyNow['seller_product_id'])
                    ->where('product_id', $product->id)
                    ->where('is_active', true)
                    ->first();

                if (!$sellerProduct) {
                session()->forget('buy_now');
                session()->forget('selected_cart_ids');

                    return redirect()->route('products.index')
                        ->with('error', 'Penawaran Seller sudah tidak tersedia.');
                }
            }

            $cart = new Cart([
                'product_id' => $product->id,
                'quantity' => $buyNow['quantity'],
            ]);

            $cart->setRelation('product', $product);
            $cart->setRelation('sellerProduct', $sellerProduct);

            $carts = collect([$cart]);
        } else {
            $selectedCartIds = session('selected_cart_ids');

            $cartQuery = Cart::with([
                'product',
                'sellerProduct.seller'
            ])->where('user_id', auth()->id());

            if (is_array($selectedCartIds) && !empty($selectedCartIds)) {
                $cartQuery->whereIn('id', $selectedCartIds);
            }

            $carts = $cartQuery->get();

            if ($carts->isEmpty()) {
                session()->forget('selected_cart_ids');

                return redirect()->route('cart.index')
                    ->with('error', 'Pilih minimal satu produk untuk checkout.');
            }
        }

        $addresses = Address::where('user_id', auth()->id())
            ->orderByDesc('is_default')
            ->get();

        $subtotal = $carts->sum(function ($cart) {
            $price = $cart->sellerProduct
                ? $cart->sellerProduct->final_price
                : $cart->product->price;

            return $price * $cart->quantity;
        });

        return view('checkout.index', compact(
            'carts',
            'addresses',
            'subtotal'
        ));
    }

    // MEMULAI PEMBELIAN LANGSUNG
    public function buyNow(Request $request, $productId)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'seller_product_id' => ['nullable', 'integer'],
        ]);

        $product = Product::where('id', $productId)
            ->where('status', 'active')
            ->firstOrFail();

        $sellerProductId = null;

        if (!empty($validated['seller_product_id'])) {
            $sellerProduct = SellerProduct::where(
                'id',
                $validated['seller_product_id']
            )
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->firstOrFail();

            $sellerProductId = $sellerProduct->id;
        }

        session()->forget('selected_cart_ids');

        session()->put('buy_now', [
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'seller_product_id' => $sellerProductId,
        ]);

        return redirect()->route('checkout.index');
    }

    // MEMBUAT PESANAN
    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'shipping_method' => 'required|in:regular,express,same_day',
            'payment_method' => 'required|in:bank_transfer,qris,cod',
            'payment_proof' => 'required_if:payment_method,bank_transfer,qris|nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $address = Address::where('id', $request->address_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // JIKA CHECKOUT DARI TOMBOL BELI SEKARANG
        $buyNow = session('buy_now');

        if (is_array($buyNow)) {
            $order = DB::transaction(function () use ($address, $buyNow, $validated) {
                $product = Product::where('id', $buyNow['product_id'])
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->firstOrFail();

                $sellerProduct = null;

                if (!empty($buyNow['seller_product_id'])) {
                    $sellerProduct = SellerProduct::where(
                        'id',
                        $buyNow['seller_product_id']
                    )
                        ->where('product_id', $product->id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->firstOrFail();
                }

                $quantity = (int) $buyNow['quantity'];

                $price = $sellerProduct
                    ? $sellerProduct->final_price
                    : $product->price;

                $subtotal = $price * $quantity;

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => 'DS-' . strtoupper(Str::random(10)),
                    'subtotal' => $subtotal,
                    'shipping_cost' => 0,
                    'shipping_method' => $validated['shipping_method'],
                    'payment_method' => $validated['payment_method'],
                    'total' => $subtotal,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'shipping_address' => $address->full_address,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'seller_id' => $sellerProduct
                        ? $sellerProduct->seller_id
                        : null,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);

                return $order;
            });

            if ($request->hasFile('payment_proof')) {
                $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
                $order->update(['payment_proof_path' => $proofPath]);
            }

            session()->forget('buy_now');
            session()->forget('selected_cart_ids');

            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dibuat!');
        }

        // CHECKOUT DARI BARANG YANG DIPILIH DI KERANJANG
        $selectedCartIds = session('selected_cart_ids');

        $order = DB::transaction(function () use ($address, $selectedCartIds, $validated) {
            $cartQuery = Cart::with([
                'product',
                'sellerProduct'
            ])
                ->where('user_id', auth()->id());

            if (is_array($selectedCartIds) && !empty($selectedCartIds)) {
                $cartQuery->whereIn('id', $selectedCartIds);
            }

            $carts = $cartQuery->lockForUpdate()->get();

            if ($carts->isEmpty()) {
                throw new \RuntimeException(
                    'Tidak ada produk yang dipilih untuk checkout.'
                );
            }

            if (
                is_array($selectedCartIds) &&
                count($carts) !== count($selectedCartIds)
            ) {
                throw new \RuntimeException(
                    'Pilihan produk berubah. Silakan pilih ulang dari keranjang.'
                );
            }

            $subtotal = 0;

            foreach ($carts as $cart) {
                if (!$cart->product || $cart->product->status !== 'active') {
                    throw new \RuntimeException(
                        'Salah satu produk sudah tidak tersedia.'
                    );
                }

                if ($cart->seller_product_id && !$cart->sellerProduct) {
                    throw new \RuntimeException(
                        'Penawaran Seller sudah tidak tersedia.'
                    );
                }

                if ($cart->sellerProduct && !$cart->sellerProduct->is_active) {
                    throw new \RuntimeException(
                        'Salah satu produk Seller sudah tidak aktif.'
                    );
                }

                $price = $cart->sellerProduct
                    ? $cart->sellerProduct->final_price
                    : $cart->product->price;

                $subtotal += $price * $cart->quantity;
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'DS-' . strtoupper(Str::random(10)),
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                    'shipping_method' => $validated['shipping_method'],
                    'payment_method' => $validated['payment_method'],
                'total' => $subtotal,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'shipping_address' => $address->full_address,
            ]);

            foreach ($carts as $cart) {
                $sellerProduct = $cart->sellerProduct;

                $price = $sellerProduct
                    ? $sellerProduct->final_price
                    : $cart->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'seller_id' => $sellerProduct
                        ? $sellerProduct->seller_id
                        : null,
                    'product_name' => $cart->product->name,
                    'price' => $price,
                    'quantity' => $cart->quantity,
                    'subtotal' => $price * $cart->quantity,
                ]);
            }

            $deleteQuery = Cart::where('user_id', auth()->id());

            if (is_array($selectedCartIds) && !empty($selectedCartIds)) {
                $deleteQuery->whereIn('id', $selectedCartIds);
            }

            $deleteQuery->delete();

            return $order;
        });

        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
            $order->update(['payment_proof_path' => $proofPath]);
        }

        session()->forget('selected_cart_ids');
        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}