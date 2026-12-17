<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StoreFollow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StoreFollowController extends Controller
{
    public function index(): View
    {
        $follows = StoreFollow::with([
            'seller' => function ($query) {
                $query->withCount([
                    'products' => function ($productQuery) {
                        $productQuery->where('status', 'active');
                    }
                ]);
            }
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

        return view('customer.followed-stores.index', compact('follows'));
    }

    public function toggle($id): RedirectResponse
    {
        $seller = User::where('id', $id)
            ->where('reseller_status', 'approved')
            ->firstOrFail();

        if (Auth::id() === $seller->id) {
            return back()->with('error', 'Kamu tidak bisa mengikuti toko sendiri.');
        }

        $follow = StoreFollow::where('user_id', Auth::id())
            ->where('seller_id', $seller->id)
            ->first();

        if ($follow) {
            $follow->delete();

            return back()->with('success', 'Kamu berhenti mengikuti toko ini.');
        }

        StoreFollow::create([
            'user_id' => Auth::id(),
            'seller_id' => $seller->id,
        ]);

        return back()->with('success', 'Berhasil mengikuti toko ini.');
    }
}
