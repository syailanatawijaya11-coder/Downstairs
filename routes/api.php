<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CustomerAuthController;

// ==========================================
// CUSTOMER AUTHENTICATION
// ==========================================

// Login customer (tanpa token)
Route::post('/customer/login', [CustomerAuthController::class, 'login']);

// ==========================================
// ROUTE YANG MEMBUTUHKAN LOGIN
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // Data customer yang sedang login
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    });

    // Logout customer
    Route::post('/customer/logout', [CustomerAuthController::class, 'logout']);

    // ======================================
    // CUSTOMER ADDRESS
    // ======================================

    // Menampilkan semua alamat
    Route::get('/addresses', [AddressController::class, 'index']);

    // Menambahkan alamat
    Route::post('/addresses', [AddressController::class, 'store']);

    // Menampilkan detail alamat
    Route::get('/addresses/{id}', [AddressController::class, 'show']);

    // Mengedit alamat
    Route::put('/addresses/{id}', [AddressController::class, 'update']);

    // Menghapus alamat
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy']);

    // Mengatur alamat utama
    Route::patch('/addresses/{id}/default', [AddressController::class, 'setDefault']);

});
