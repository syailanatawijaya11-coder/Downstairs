<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminCommissionController extends Controller
{
    /**
     * MENAMPILKAN DATA KOMISI RESELLER
     */
    public function index(Request $request)
    {
        // VALIDASI FILTER
        $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'paid',
                    'cancelled',
                ]),
            ],
        ]);

        // QUERY DATA KOMISI
        $query = Commission::with([
            'order',
            'orderItem',
            'seller',
        ]);

        // PENCARIAN
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('seller', function ($sellerQuery) use ($search) {

                    $sellerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('store_name', 'like', "%{$search}%");

                })->orWhereHas('order', function ($orderQuery) use ($search) {

                    $orderQuery->where('order_number', 'like', "%{$search}%");

                });

            });
        }

        // FILTER STATUS KOMISI
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // AMBIL DATA KOMISI
        $commissions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        // =====================================
        // RINGKASAN KOMISI
        // =====================================

        // TOTAL KOMISI DOWNSTAIRS
        $totalCommission = Commission::where('status', '!=', 'cancelled')
            ->sum('commission_amount');

        // KOMISI YANG MASIH PENDING
        $totalPending = Commission::where('status', 'pending')
            ->sum('commission_amount');

        // KOMISI YANG SUDAH DIBAYARKAN
        $totalPaid = Commission::where('status', 'paid')
            ->sum('commission_amount');

        // TOTAL PENDAPATAN RESELLER
        $totalSellerRevenue = Commission::where('status', '!=', 'cancelled')
            ->sum('seller_revenue');

        // TOTAL TRANSAKSI KOMISI
        $totalTransactions = Commission::where('status', '!=', 'cancelled')
            ->count();


        return view('admin.commissions.index', compact(
            'commissions',
            'totalCommission',
            'totalPending',
            'totalPaid',
            'totalSellerRevenue',
            'totalTransactions'
        ));
    }


    /**
     * MEMPERBARUI STATUS KOMISI
     */
    public function updateStatus(Request $request, $id)
    {
        // VALIDASI STATUS
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'paid',
                    'cancelled',
                ]),
            ],
        ]);

        DB::transaction(function () use ($validated, $id) {

            $commission = Commission::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // KOMISI YANG DIBATALKAN TIDAK BOLEH DIBAYAR
            if (
                $commission->status === 'cancelled'
                && $validated['status'] === 'paid'
            ) {
                throw new \DomainException(
                    'Komisi yang dibatalkan tidak dapat dibayarkan.'
                );
            }

            // UPDATE STATUS KOMISI
            $commission->update([
                'status' => $validated['status'],
            ]);

        });

        return back()->with(
            'success',
            'Status komisi berhasil diperbarui.'
        );
    }
}
