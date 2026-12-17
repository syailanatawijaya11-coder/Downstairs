<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    // DAFTAR PESANAN CUSTOMER
    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    // DETAIL PESANAN CUSTOMER
    public function show($id)
    {
        $order = Order::with('items')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('customer.orders.show', compact('order'));
    }
}
