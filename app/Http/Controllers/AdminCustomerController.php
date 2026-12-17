<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    // DAFTAR PELANGGAN
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = User::where('role', 'customer')
            ->withCount('orders');

        // PENCARIAN PELANGGAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK PELANGGAN
        $totalCustomers = User::where('role', 'customer')->count();

        $totalOrders = User::where('role', 'customer')
            ->withCount('orders')
            ->get()
            ->sum('orders_count');

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'totalOrders'
        ));
    }

    // DETAIL PELANGGAN
    public function show($id)
    {
        $customer = User::where('role', 'customer')
            ->with([
                'orders' => function ($query) {
                    $query->latest();
                },
                'addresses',
            ])
            ->findOrFail($id);

        return view('admin.customers.show', compact('customer'));
    }
}
