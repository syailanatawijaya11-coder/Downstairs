<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    /**
     * MENAMPILKAN SEMUA PESANAN
     */
    public function index(Request $request)
    {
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
                    'processing',
                    'shipped',
                    'completed',
                    'cancelled',
                ]),
            ],

            'payment_status' => [
                'nullable',
                Rule::in([
                    'unpaid',
                    'paid',
                    'failed',
                    'refunded',
                ]),
            ],
        ]);

        $query = Order::with('user');

        // PENCARIAN PESANAN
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

        // FILTER STATUS PESANAN
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FILTER STATUS PEMBAYARAN
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // AMBIL DATA PESANAN
        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }


    /**
     * MENAMPILKAN DETAIL PESANAN
     */
    public function show($id)
    {
        $order = Order::with([
            'user',
            'items.product',
            'items.seller',
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }


    /**
     * MEMPERBARUI STATUS PESANAN
     */
    public function updateStatus(Request $request, $id)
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

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }


    /**
     * MEMPERBARUI STATUS PEMBAYARAN
     * SEKALIGUS MENGELOLA KOMISI RESELLER
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $validated = $request->validate([

            'payment_status' => [
                'required',
                Rule::in([
                    'unpaid',
                    'paid',
                    'failed',
                    'refunded',
                ]),
            ],

        ]);

        DB::transaction(function () use ($validated, $id) {

            // AMBIL PESANAN DAN KUNCI SELAMA TRANSAKSI
            $order = Order::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // UPDATE STATUS PEMBAYARAN
            $order->update([
                'payment_status' => $validated['payment_status'],
            ]);


            // =====================================
            // JIKA PEMBAYARAN SUDAH DIBAYAR
            // =====================================

            if ($validated['payment_status'] === 'paid') {

                // AMBIL ITEM PESANAN MILIK RESELLER
                $orderItems = $order->items()
                    ->whereNotNull('seller_id')
                    ->get();

                foreach ($orderItems as $item) {

                    // TOTAL PENJUALAN ITEM
                    $saleAmount = (float) $item->subtotal;

                    // KOMISI DOWNSTAIRS 10%
                    $commissionRate = 10;

                    $commissionAmount = round(
                        $saleAmount * $commissionRate / 100,
                        2
                    );

                    // PENDAPATAN RESELLER 90%
                    $sellerRevenue = round(
                        $saleAmount - $commissionAmount,
                        2
                    );

                    // CEK APAKAH KOMISI SUDAH ADA
                    $commission = Commission::where(
                        'order_item_id',
                        $item->id
                    )
                        ->lockForUpdate()
                        ->first();


                    // BUAT KOMISI BARU JIKA BELUM ADA
                    if (!$commission) {

                        Commission::create([

                            'order_id' => $order->id,
                            'order_item_id' => $item->id,
                            'seller_id' => $item->seller_id,

                            'sale_amount' => $saleAmount,
                            'commission_rate' => $commissionRate,
                            'commission_amount' => $commissionAmount,
                            'seller_revenue' => $sellerRevenue,

                            'status' => 'pending',

                        ]);

                    }

                    // AKTIFKAN KEMBALI KOMISI JIKA SEBELUMNYA DIBATALKAN
                    elseif ($commission->status === 'cancelled') {

                        $commission->update([

                            'sale_amount' => $saleAmount,
                            'commission_rate' => $commissionRate,
                            'commission_amount' => $commissionAmount,
                            'seller_revenue' => $sellerRevenue,

                            'status' => 'pending',

                        ]);

                    }

                }

            }


            // =====================================
            // JIKA PEMBAYARAN DIKEMBALIKAN
            // =====================================

            if ($validated['payment_status'] === 'refunded') {

                Commission::where('order_id', $order->id)
                    ->where('status', '!=', 'cancelled')
                    ->update([
                        'status' => 'cancelled',
                    ]);

            }

        });


        return back()->with(
            'success',
            'Status pembayaran dan komisi reseller berhasil diperbarui.'
        );
    }
}
