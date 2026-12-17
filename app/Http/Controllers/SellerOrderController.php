<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SellerOrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('order_items.seller_id', auth()->id())
            ->select(
                'order_items.id',
                'order_items.order_id',
                'order_items.product_name',
                'order_items.price',
                'order_items.quantity',
                'order_items.subtotal',
                'order_items.status as item_status',
                'orders.order_number',
                'orders.recipient_name',
                'orders.phone',
                'orders.shipping_address',
                'orders.payment_method',
                'orders.payment_status',
                'orders.payment_proof_path',
                'orders.created_at as ordered_at'
            )
            ->orderByDesc('orders.created_at')
            ->paginate(15);

        return view('seller.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $itemId)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'processing',
                    'shipped',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        $item = DB::table('order_items')
            ->where('id', $itemId)
            ->where('seller_id', auth()->id())
            ->first();

        if (!$item) {
            abort(404);
        }

        DB::table('order_items')
            ->where('id', $itemId)
            ->where('seller_id', auth()->id())
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Status pesanan produk berhasil diperbarui.'
        );
    }
}