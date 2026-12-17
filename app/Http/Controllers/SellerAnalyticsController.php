<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\SellerProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SellerAnalyticsController extends Controller
{
    private function getSeller()
    {
        $seller = Auth::user();

        if (!$seller || $seller->reseller_status !== 'approved') {
            return null;
        }

        return $seller;
    }

    public function finance(Request $request)
    {
        $seller = $this->getSeller();

        if (!$seller) {
            return redirect()->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }

        $baseQuery = Commission::where('seller_id', $seller->id);

        $totalSales = (clone $baseQuery)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('sale_amount');

        $totalCommission = (clone $baseQuery)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('commission_amount');

        $totalRevenue = (clone $baseQuery)
            ->whereIn('status', ['pending', 'paid'])
            ->sum('seller_revenue');

        $pendingRevenue = (clone $baseQuery)
            ->where('status', 'pending')
            ->sum('seller_revenue');

        $paidRevenue = (clone $baseQuery)
            ->where('status', 'paid')
            ->sum('seller_revenue');

        $totalTransactions = (clone $baseQuery)
            ->whereIn('status', ['pending', 'paid'])
            ->count();

        $query = Commission::with(['order', 'orderItem'])
            ->where('seller_id', $seller->id);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($orderQuery) use ($search) {
                    $orderQuery->where('order_number', 'like', "%{$search}%");
                })->orWhereHas('orderItem', function ($itemQuery) use ($search) {
                    $itemQuery->where('product_name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status') &&
            in_array($request->status, ['pending', 'paid', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        return view('seller.finance.index', compact(
            'seller',
            'totalSales',
            'totalCommission',
            'totalRevenue',
            'pendingRevenue',
            'paidRevenue',
            'totalTransactions',
            'transactions'
        ));
    }

    public function performance()
    {
        $seller = $this->getSeller();

        if (!$seller) {
            return redirect()->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }

        $validCommissions = Commission::where('seller_id', $seller->id)
            ->whereIn('status', ['pending', 'paid']);

        $totalOrders = (clone $validCommissions)
            ->distinct('order_id')
            ->count('order_id');

        $totalRevenue = (clone $validCommissions)
            ->sum('seller_revenue');

        $totalUnitsSold = DB::table('commissions')
            ->join('order_items', 'commissions.order_item_id', '=', 'order_items.id')
            ->where('commissions.seller_id', $seller->id)
            ->whereIn('commissions.status', ['pending', 'paid'])
            ->sum('order_items.quantity');

        $totalProducts = SellerProduct::where('seller_id', $seller->id)->count();

        $activeProducts = SellerProduct::where('seller_id', $seller->id)
            ->where('is_active', true)
            ->count();

        $topProducts = DB::table('commissions')
            ->join('order_items', 'commissions.order_item_id', '=', 'order_items.id')
            ->where('commissions.seller_id', $seller->id)
            ->whereIn('commissions.status', ['pending', 'paid'])
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(commissions.seller_revenue) as total_revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $monthlyData = DB::table('commissions')
            ->where('seller_id', $seller->id)
            ->whereIn('status', ['pending', 'paid'])
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_key"),
                DB::raw('SUM(seller_revenue) as revenue')
            )
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get()
            ->keyBy('month_key');

        $salesChart = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $key = $month->format('Y-m');

            $salesChart->push([
                'label' => $month->translatedFormat('M Y'),
                'revenue' => (float) ($monthlyData[$key]->revenue ?? 0),
            ]);
        }

        return view('seller.performance.index', compact(
            'seller',
            'totalOrders',
            'totalRevenue',
            'totalUnitsSold',
            'totalProducts',
            'activeProducts',
            'topProducts',
            'salesChart'
        ));
    }
}