<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\SellerProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResellerDashboardController extends Controller
{
    public function index()
    {
        $reseller = Auth::user();

        if ($reseller->reseller_status !== 'approved') {
            return redirect()
                ->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }

        // DATA PRODUK
        $totalProducts = SellerProduct::where('seller_id', $reseller->id)->count();

        $activeProducts = SellerProduct::where('seller_id', $reseller->id)
            ->where('is_active', true)
            ->count();

        // RINGKASAN PESANAN
        $sellerOrders = OrderItem::where('seller_id', $reseller->id);

        $totalOrders = (clone $sellerOrders)
            ->distinct('order_id')
            ->count('order_id');

        $needToShip = (clone $sellerOrders)
            ->whereHas('order', function ($query) {
                $query->where('status', 'processing');
            })
            ->distinct('order_id')
            ->count('order_id');

        $cancelledOrders = (clone $sellerOrders)
            ->whereHas('order', function ($query) {
                $query->where('status', 'cancelled');
            })
            ->distinct('order_id')
            ->count('order_id');

        // FITUR PENGEMBALIAN DAN PENILAIAN BELUM TERSEDIA
        $returnOrders = 0;
        $totalReviews = 0;

        // PENDAPATAN DAN KOMISI
        $totalRevenue = DB::table('commissions')
            ->where('seller_id', $reseller->id)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('seller_revenue');

        $totalCommission = DB::table('commissions')
            ->where('seller_id', $reseller->id)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('commission_amount');

        $paidRevenue = DB::table('commissions')
            ->where('seller_id', $reseller->id)
            ->where('status', 'paid')
            ->sum('seller_revenue');

        // PESANAN TERBARU
        $recentOrders = OrderItem::with(['order.user', 'product'])
            ->where('seller_id', $reseller->id)
            ->latest()
            ->take(5)
            ->get();

        // PRODUK TERBARU
        $recentProducts = SellerProduct::with('product')
            ->where('seller_id', $reseller->id)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'reseller',
            'totalProducts',
            'activeProducts',
            'totalOrders',
            'needToShip',
            'cancelledOrders',
            'returnOrders',
            'totalReviews',
            'totalRevenue',
            'totalCommission',
            'paidRevenue',
            'recentOrders',
            'recentProducts'
        ));
    }
}
