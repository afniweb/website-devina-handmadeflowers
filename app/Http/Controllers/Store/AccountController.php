<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function profile(Request $request)
    {
        $user = $request->user();
        $recentOrdersCount = $user->orders()->count();
        return view('store.account.profile', compact('user', 'recentOrdersCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'district' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'address_note' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profil & alamat pengiriman berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user();
        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Kata sandi akun Anda berhasil diubah.');
    }

    public function orders(Request $request)
    {
        $query = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(8)->withQueryString();
        $statuses = Order::statuses();

        return view('store.account.orders', compact('orders', 'statuses'));
    }

    public function showOrder(Order $order, WhatsAppService $waService)
    {
        // Strict RBAC check via OrderPolicy: customers can ONLY view their own orders
        $this->authorize('view', $order);

        $order->load(['items.product', 'statusHistories.actor', 'whatsappLogs']);
        $waChatOrderUrl = $waService->buildDirectChatUrl(
            "Halo Atelier Fleur, saya ingin menanyakan progres pesanan *{$order->order_code}* a.n. {$order->recipient_name}."
        );

        return view('store.account.order-detail', compact('order', 'waChatOrderUrl'));
    }
}
