<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SellerStoreProfileController extends Controller
{
    public function edit()
    {
        $seller = Auth::user();

        if ($seller->reseller_status !== 'approved') {
            return redirect()
                ->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }

        return view('seller.store-profile.edit', compact('seller'));
    }

    public function update(Request $request)
    {
        $seller = Auth::user();

        if ($seller->reseller_status !== 'approved') {
            return redirect()
                ->route('home')
                ->with('error', 'Akun Seller kamu belum disetujui admin.');
        }

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'store_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_name.max' => 'Nama toko maksimal 100 karakter.',
            'store_logo.image' => 'File harus berupa gambar.',
            'store_logo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'store_logo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = [
            'store_name' => $validated['store_name'],
        ];

        if ($request->hasFile('store_logo')) {
            if ($seller->store_logo) {
                Storage::disk('public')->delete($seller->store_logo);
            }

            $data['store_logo'] = $request->file('store_logo')
                ->store('store-logos', 'public');
        }

        $seller->update($data);

        return redirect()
            ->route('seller.store-profile.edit')
            ->with('success', 'Profil toko berhasil diperbarui.');
    }
}