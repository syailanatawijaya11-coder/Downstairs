<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class CustomerProfileController extends Controller
{
    // HALAMAN PROFIL
    public function index()
    {
        $user = auth()->user();

        return view('customer.profile.index', compact('user'));
    }

    // HALAMAN ALAMAT
    public function addresses()
    {
        $user = auth()->user();
        $addresses = $user->addresses()->latest()->get();

        return view('customer.addresses.index', compact(
            'user',
            'addresses'
        ));
    }

    // HALAMAN UBAH PASSWORD
    public function editPassword()
    {
        $user = auth()->user();

        return view('customer.password.index', compact('user'));
    }

    // UPDATE PROFIL
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        auth()->user()->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // UPDATE FOTO PROFIL
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = auth()->user();

        $newPhoto = $request->file('photo')
            ->store('profile-photos', 'public');

        if (!$newPhoto) {
            return back()->with('error', 'Foto gagal diunggah.');
        }

        $oldPhoto = $user->photo;

        $user->update([
            'photo' => $newPhoto,
        ]);

        if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    // UPDATE PASSWORD
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    // TAMBAH ALAMAT
    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($user, $validated) {
            $isFirstAddress = !$user->addresses()->exists();

            $user->addresses()->create([
                ...$validated,
                'is_default' => $isFirstAddress,
            ]);
        });

        return back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    // UPDATE ALAMAT
    public function updateAddress(Request $request, $id)
    {
        $address = auth()->user()->addresses()->findOrFail($id);

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ]);

        $address->update($validated);

        return back()->with('success', 'Alamat berhasil diperbarui.');
    }

    // HAPUS ALAMAT
    public function destroyAddress($id)
    {
        $user = auth()->user();
        $address = $user->addresses()->findOrFail($id);

        $wasDefault = $address->is_default;

        DB::transaction(function () use ($user, $address, $wasDefault) {
            $address->delete();

            if ($wasDefault) {
                $nextAddress = $user->addresses()->oldest()->first();

                if ($nextAddress) {
                    $nextAddress->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    // PILIH ALAMAT UTAMA
    public function setDefaultAddress($id)
    {
        $user = auth()->user();
        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update([
                'is_default' => false,
            ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return back()->with('success', 'Alamat utama berhasil diperbarui.');
    }
}
