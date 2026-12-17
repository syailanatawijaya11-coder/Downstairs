<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        // Pencarian pesanan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $allowedStatuses = [
                'unpaid',
                'paid',
                'failed',
                'refunded',
            ];

            if (in_array($request->payment_status, $allowedStatuses)) {
                $query->where('payment_status', $request->payment_status);
            }
        }

        $payments = $query->latest()->paginate(10)->withQueryString();

        // Ringkasan pembayaran
        $totalTransactions = Order::count();

        $totalPaid = Order::where('payment_status', 'paid')
            ->sum('total');

        $totalUnpaid = Order::where('payment_status', 'unpaid')
            ->count();

        $totalFailed = Order::where('payment_status', 'failed')
            ->count();

        $totalRefunded = Order::where('payment_status', 'refunded')
            ->count();

        return view('admin.payments.index', compact(
            'payments',
            'totalTransactions',
            'totalPaid',
            'totalUnpaid',
            'totalFailed',
            'totalRefunded'
        ));
    }
}
