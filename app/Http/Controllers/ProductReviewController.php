<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, $orderId, $productId)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'review.max' => 'Ulasan maksimal 2000 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $order = Order::where('id', $orderId)
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->whereHas('items', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->firstOrFail();

        $product = Product::findOrFail($productId);

        $alreadyReviewed = ProductReview::where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk produk ini pada pesanan tersebut.');
        }

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('reviews', 'public')
            : null;

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'photo' => $photoPath,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan produk berhasil dikirim.');
    }
}
