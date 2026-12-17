<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    // MENAMPILKAN SEMUA ALAMAT CUSTOMER
    public function index(Request $request)
    {
        $addresses = $request->user()
            ->addresses()
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar alamat berhasil diambil.',
            'data' => $addresses,
        ]);
    }

    // MENAMBAHKAN ALAMAT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'is_default' => 'sometimes|boolean',
        ]);

        $user = $request->user();

        $isDefault = $validated['is_default'] ?? false;

        if (!$user->addresses()->exists()) {
            $isDefault = true;
        }

        if ($isDefault) {
            $user->addresses()->update([
                'is_default' => false,
            ]);
        }

        $validated['is_default'] = $isDefault;

        $address = $user->addresses()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Alamat berhasil ditambahkan.',
            'data' => $address,
        ], 201);
    }

    // MENAMPILKAN DETAIL ALAMAT
    public function show(Request $request, $id)
    {
        $address = $request->user()
            ->addresses()
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $address,
        ]);
    }

    // MENGEDIT ALAMAT
    public function update(Request $request, $id)
    {
        $address = $request->user()
            ->addresses()
            ->findOrFail($id);

        $validated = $request->validate([
            'recipient_name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'full_address' => 'sometimes|required|string',
            'province' => 'sometimes|required|string|max:100',
            'city' => 'sometimes|required|string|max:100',
            'district' => 'sometimes|required|string|max:100',
            'postal_code' => 'sometimes|required|string|max:10',
        ]);

        $address->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Alamat berhasil diperbarui.',
            'data' => $address,
        ]);
    }

    // MENGHAPUS ALAMAT
    public function destroy(Request $request, $id)
    {
        $address = $request->user()
            ->addresses()
            ->findOrFail($id);

        $wasDefault = $address->is_default;

        $address->delete();

        if ($wasDefault) {
            $nextAddress = $request->user()
                ->addresses()
                ->first();

            if ($nextAddress) {
                $nextAddress->update([
                    'is_default' => true,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Alamat berhasil dihapus.',
        ]);
    }

    // MENJADIKAN ALAMAT UTAMA
    public function setDefault(Request $request, $id)
    {
        $user = $request->user();

        $address = $user->addresses()->findOrFail($id);

        $user->addresses()->update([
            'is_default' => false,
        ]);

        $address->update([
            'is_default' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Alamat utama berhasil diperbarui.',
            'data' => $address,
        ]);
    }
}
