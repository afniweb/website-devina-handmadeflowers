<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $items = CartItem::with('product.category')
                ->where('user_id', Auth::id())
                ->latest()
                ->get()
                ->filter(fn ($item) => $item->product && $item->product->is_active);
            $isGuest = false;
        } else {
            $raw = session('guest_cart', []);
            $items = collect($raw)->map(function ($entry, $key) {
                $product = Product::with('category')->find($entry['product_id'] ?? 0);
                if (!$product || !$product->is_active) {
                    return null;
                }
                $unitPrice = (int) $product->price + (int) ($entry['size_price_delta'] ?? 0);
                return (object) [
                    'id' => $key,
                    'product' => $product,
                    'quantity' => (int) ($entry['quantity'] ?? 1),
                    'size' => $entry['size'] ?? 'Medium',
                    'size_price_delta' => (int) ($entry['size_price_delta'] ?? 0),
                    'ribbon_color' => $entry['ribbon_color'] ?? 'Cream Ivory',
                    'greeting_card_note' => $entry['greeting_card_note'] ?? null,
                    'unit_price' => $unitPrice,
                    'subtotal' => $unitPrice * (int) ($entry['quantity'] ?? 1),
                ];
            })->filter()->values();
            $isGuest = true;
        }

        $subtotal = $items->sum('subtotal');

        return view('store.cart', compact('items', 'subtotal', 'isGuest'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'size' => ['nullable', 'string', 'max:40'],
            'ribbon_color' => ['nullable', 'string', 'max:160'],
            'greeting_card_note' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::where('id', $data['product_id'])->where('is_active', true)->firstOrFail();
        $qty = (int) ($data['quantity'] ?? 1);

        if ($product->stock < $qty) {
            return back()->with('error', 'Maaf, stok bouquet "' . $product->name . '" hanya tersisa ' . $product->stock . '.');
        }

        $size = $data['size'] ?: 'Standar';
        $delta = 0;
        $color = trim((string) ($data['ribbon_color'] ?? '')) ?: 'Sesuai foto';
        $note = trim((string) ($data['greeting_card_note'] ?? '')) ?: null;

        if (Auth::check()) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->where('size', $size)
                ->where('ribbon_color', $color)
                ->where('greeting_card_note', $note)
                ->first();

            if ($existing) {
                $newQty = min($existing->quantity + $qty, $product->stock);
                $existing->update(['quantity' => $newQty]);
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'size' => $size,
                    'size_price_delta' => $delta,
                    'ribbon_color' => $color,
                    'greeting_card_note' => $note,
                ]);
            }
        } else {
            $cart = session('guest_cart', []);
            $key = md5($product->id . '|' . $size . '|' . $color . '|' . ($note ?? ''));
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] = min($cart[$key]['quantity'] + $qty, $product->stock);
            } else {
                $cart[$key] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'size' => $size,
                    'size_price_delta' => $delta,
                    'ribbon_color' => $color,
                    'greeting_card_note' => $note,
                ];
            }
            session(['guest_cart' => $cart]);
        }

        return back()->with('success', '"' . $product->name . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $itemId)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        if (Auth::check()) {
            $item = CartItem::where('user_id', Auth::id())->where('id', $itemId)->with('product')->firstOrFail();
            if ($item->product && $data['quantity'] > $item->product->stock) {
                return back()->with('error', 'Stok tersedia hanya ' . $item->product->stock . ' item.');
            }
            $item->update(['quantity' => $data['quantity']]);
        } else {
            $cart = session('guest_cart', []);
            if (isset($cart[$itemId])) {
                $product = Product::find($cart[$itemId]['product_id']);
                $max = $product ? $product->stock : 1;
                $cart[$itemId]['quantity'] = min($data['quantity'], max(1, $max));
                session(['guest_cart' => $cart]);
            }
        }

        return back()->with('success', 'Kuantitas keranjang diperbarui.');
    }

    public function remove(string $itemId)
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->where('id', $itemId)->delete();
        } else {
            $cart = session('guest_cart', []);
            unset($cart[$itemId]);
            session(['guest_cart' => $cart]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
