<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\StoreFollow;
use Illuminate\Support\Facades\Auth;

class PublicSellerStoreController extends Controller
{
    public function show($id)
    {
        $seller = User::where('id', $id)
            ->where('reseller_status', 'approved')
            ->firstOrFail();

        $products = Product::with('category')
            ->where('seller_id', $seller->id)
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $followerCount = StoreFollow::where('seller_id', $seller->id)->count();

        $isFollowing = Auth::check()
            ? StoreFollow::where('user_id', Auth::id())
                ->where('seller_id', $seller->id)
                ->exists()
            : false;

        return view('seller.public-store.show', compact(
            'seller',
            'products',
            'followerCount',
            'isFollowing'
        ));
    }
}