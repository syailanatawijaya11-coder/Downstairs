<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class SellerCategoryController extends Controller
{
    public function index()
    {
        $seller = Auth::user();

        if ($seller->reseller_status !== 'approved') {
            return redirect()
                ->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }
        

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.categories.index', compact(
            'seller',
            'categories'
        ));
    }
}