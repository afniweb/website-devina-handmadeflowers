<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Pengelola toko.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $this->syncGuestCart($user);

        if ($user->isOwner()) {
            return redirect()->intended(route('owner.analytics'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '.');
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Panel Operasional, ' . $user->name . '.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:350'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->syncGuestCart($user);

        return redirect()->route('home')
            ->with('success', 'Akun "' . $user->name . '" berhasil terdaftar di database & Anda sudah otomatis masuk!');
    }

    public function showStaffLogin()
    {
        return view('auth.staff-login');
    }

    public function staffLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Kredensial staf tidak valid.',
            ])->onlyInput('email');
        }

        $user = Auth::user();
        if (!$user->isStaff()) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Portal ini khusus untuk Admin & Pengelola. Pelanggan silakan login di halaman utama.',
            ])->onlyInput('email');
        }

        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun staf Anda telah dinonaktifkan oleh Pengelola.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $user->isOwner()
            ? redirect()->route('owner.analytics')->with('success', 'Login Pengelola berhasil.')
            : redirect()->route('admin.dashboard')->with('success', 'Login Admin berhasil.');
    }

    public function logout(Request $request)
    {
        $wasStaff = Auth::check() && Auth::user()->isStaff();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasStaff ? 'staff.login' : 'home')
            ->with('success', 'Anda telah keluar dari akun.');
    }

    protected function syncGuestCart(User $user): void
    {
        if (!$user->isCustomer()) {
            return;
        }

        $guestCart = session('guest_cart', []);
        if (empty($guestCart)) {
            return;
        }

        foreach ($guestCart as $item) {
            $product = Product::find($item['product_id'] ?? 0);
            if (!$product || !$product->is_active || $product->stock < 1) {
                continue;
            }

            $existing = CartItem::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->where('size', $item['size'] ?? 'Medium')
                ->where('ribbon_color', $item['ribbon_color'] ?? 'Cream Ivory')
                ->where('greeting_card_note', $item['greeting_card_note'] ?? null)
                ->first();

            if ($existing) {
                $existing->increment('quantity', min((int) ($item['quantity'] ?? 1), $product->stock));
            } else {
                CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => min((int) ($item['quantity'] ?? 1), $product->stock),
                    'size' => $item['size'] ?? 'Medium',
                    'size_price_delta' => (int) ($item['size_price_delta'] ?? 0),
                    'ribbon_color' => $item['ribbon_color'] ?? 'Cream Ivory',
                    'greeting_card_note' => $item['greeting_card_note'] ?? null,
                ]);
            }
        }

        session()->forget('guest_cart');
    }
}
