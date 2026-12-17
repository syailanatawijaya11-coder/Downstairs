<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // ==========================================
    // LOGIN CUSTOMER
    // ==========================================

    public function showLogin()
    {
        return view('auth.login', [
            'loginRoute' => 'login.process',
            'loginTitle' => 'Login Downstairs',
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password) ||
            $user->role === 'admin'
        ) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun belum memiliki akses.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // SEMUA CUSTOMER DAN SELLER MASUK KE HOME
        return redirect()->route('home');
    }


    // ==========================================
    // LOGIN ADMIN
    // ==========================================

    public function showAdminLogin()
    {
        return view('auth.login', [
            'loginRoute' => 'admin.login.process',
            'loginTitle' => 'Login Administrator',
        ]);
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $admin = User::where('email', $credentials['email'])
            ->where('role', 'admin')
            ->first();

        if (
            !$admin ||
            !Hash::check($credentials['password'], $admin->password)
        ) {
            return back()->withErrors([
                'email' => 'Email atau password admin salah.',
            ])->onlyInput('email');
        }

        Auth::login($admin, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }


    // ==========================================
    // REGISTER CUSTOMER
    // ==========================================

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $fullName = trim(
            $validated['first_name'] . ' ' . $validated['last_name']
        );

        $user = User::create([
            'name' => $fullName,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'customer',
            'reseller_status' => 'not_registered',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Registrasi berhasil! Selamat datang di Downstairs.');
    }


    // ==========================================
    // REGISTER SELLER
    // ==========================================

    public function showSellerRegister()
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // JIKA PENDAFTARAN MASIH MENUNGGU
        if ($user->reseller_status === 'pending') {
            return view('auth.seller-status', compact('user'));
        }

        // JIKA SUDAH DISETUJUI
        if ($user->reseller_status === 'approved') {
            return redirect()->route('reseller.dashboard');
        }

        return view('auth.seller-register', compact('user'));
    }


    public function sellerRegister(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // CEK STATUS PENDAFTARAN
        if (in_array($user->reseller_status, ['pending', 'approved'])) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'store_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'ktp' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $ktpPath = $request->file('ktp')->store('seller-ktp', 'local');

        try {
            $user->update([
                'phone' => $validated['phone'],
                'store_name' => $validated['store_name'],
                'address' => $validated['address'],
                'ktp_path' => $ktpPath,

                // ROLE TETAP CUSTOMER
                'reseller_status' => 'pending',
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($ktpPath);
            throw $exception;
        }

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Pendaftaran Seller berhasil dikirim. Silakan tunggu verifikasi admin.'
            );
    }


    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }
}
