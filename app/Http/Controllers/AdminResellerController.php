<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminResellerController extends Controller
{
    // ==========================================
    // DAFTAR SELLER
    // ==========================================

    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = User::whereIn('reseller_status', [
            'pending',
            'approved',
            'rejected',
        ]);

        // FILTER STATUS
        if (!empty($validated['status'])) {
            $query->where('reseller_status', $validated['status']);
        }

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

        // DATA SELLER
        $resellers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK
        $totalResellers = User::whereIn('reseller_status', [
            'pending',
            'approved',
            'rejected',
        ])->count();

        $totalPending = User::where('reseller_status', 'pending')->count();

        $totalApproved = User::where('reseller_status', 'approved')->count();

        $totalRejected = User::where('reseller_status', 'rejected')->count();

        return view('admin.resellers.index', compact(
            'resellers',
            'totalResellers',
            'totalPending',
            'totalApproved',
            'totalRejected'
        ));
    }


    // ==========================================
    // DETAIL SELLER
    // ==========================================

    public function show($id)
    {
        $reseller = User::whereIn('reseller_status', [
            'pending',
            'approved',
            'rejected',
        ])->findOrFail($id);

        return view('admin.resellers.show', compact('reseller'));
    }


    // ==========================================
    // MENAMPILKAN DOKUMEN KTP SELLER
    // ==========================================

    public function showKtp($id)
    {
        $reseller = User::whereIn('reseller_status', [
            'pending',
            'approved',
            'rejected',
        ])->findOrFail($id);

        if (
            empty($reseller->ktp_path) ||
            !str_starts_with($reseller->ktp_path, 'seller-ktp/')
        ) {
            abort(404, 'Dokumen KTP tidak ditemukan.');
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($reseller->ktp_path)) {
            abort(404, 'File KTP tidak tersedia.');
        }

        $filePath = $disk->path($reseller->ktp_path);

        return response()->file($filePath, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }


    // ==========================================
    // VERIFIKASI PENDAFTARAN SELLER
    // ==========================================

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'reseller_status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        $seller = User::whereIn('reseller_status', [
            'pending',
            'approved',
            'rejected',
        ])->findOrFail($id);

        // CEGAH PERUBAHAN ULANG JIKA SUDAH DIPROSES
        if ($seller->reseller_status !== 'pending') {
            return redirect()
                ->route('admin.resellers.index')
                ->with('error', 'Pendaftaran Seller ini sudah diproses.');
        }

        // HANYA MENGUBAH STATUS SELLER
        // ROLE CUSTOMER TETAP CUSTOMER
        $seller->update([
            'reseller_status' => $validated['reseller_status'],
        ]);

        $message = $validated['reseller_status'] === 'approved'
            ? 'Pendaftaran Seller berhasil disetujui.'
            : 'Pendaftaran Seller ditolak.';

        return redirect()
            ->route('admin.resellers.index')
            ->with('success', $message);
    }


    // ==========================================
    // MENGUBAH ROLE PENGGUNA
    // ==========================================

    public function updateRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => [
                'required',
                Rule::in(['customer', 'admin']),
            ],
        ]);

        $user = User::findOrFail($id);

        // CEGAH ADMIN MENGUBAH ROLE AKUNNYA SENDIRI
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with(
                'error',
                'Role akun yang sedang digunakan tidak dapat diubah.'
            );
        }

        // UBAH ROLE TANPA MENGHAPUS STATUS SELLER
        $user->update([
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }
}
