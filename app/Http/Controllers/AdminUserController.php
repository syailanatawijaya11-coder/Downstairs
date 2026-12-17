<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    // MENAMPILKAN DAN MENGELOLA DATA PENGGUNA
    public function index(Request $request)
    {
        // VALIDASI FILTER
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => [
                'nullable',
                Rule::in(['customer', 'reseller', 'admin']),
            ],
            'reseller_status' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
        ]);

        // QUERY PENGGUNA
        $query = User::query();

        // PENCARIAN
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('store_name', 'like', "%{$search}%");
            });
        }

        // FILTER ROLE
        if (!empty($validated['role'])) {
            $query->where('role', $validated['role']);
        }

        // FILTER STATUS RESELLER
        if (!empty($validated['reseller_status'])) {
            $query->where('role', 'reseller')
                ->where('reseller_status', $validated['reseller_status']);
        }

        // DATA PENGGUNA
        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // RINGKASAN PENGGUNA
        $totalUsers = User::count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalResellers = User::where('role', 'reseller')->count();

        $totalAdmins = User::where('role', 'admin')->count();

        $pendingResellers = User::where('role', 'reseller')
            ->where('reseller_status', 'pending')
            ->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalCustomers',
            'totalResellers',
            'totalAdmins',
            'pendingResellers'
        ));
    }


    // MENAMPILKAN DETAIL PENGGUNA
    public function show($id)
    {
        $user = User::with('orders')
            ->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }
}
