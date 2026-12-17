<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // TOTAL DATA
        $totalProducts = Product::count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalSellers = User::where('role', 'reseller')->count();

        $totalOrders = Order::count();

        // TOTAL PENJUALAN DARI PESANAN YANG SUDAH DIBAYAR
        $totalSales = Order::where('payment_status', 'paid')
            ->sum('total');

        // PESANAN TERBARU
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // SELLER YANG MENUNGGU VERIFIKASI
        $pendingSellers = User::where('role', 'reseller')
            ->where('reseller_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalProducts',
            'totalCustomers',
            'totalSellers',
            'totalOrders',
            'totalSales',
            'recentOrders',
            'pendingSellers'
        ));
    }
}
