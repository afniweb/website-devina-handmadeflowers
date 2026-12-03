<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $items = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get()
            ->filter(fn ($i) => $i->product && $i->product->is_active);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih bouquet terlebih dahulu.');
        }

        $subtotal = $items->sum('subtotal');
        $shippingMethods = Order::shippingMethods();
        $paymentMethods = Order::paymentMethods();
        $bankInfo = Setting::getValue('store_bank_info', 'BCA 5210-8899-12 a.n. Atelier Fleur Studio');

        return view('store.checkout', compact('user', 'items', 'subtotal', 'shippingMethods', 'paymentMethods', 'bankInfo'));
    }

    public function store(Request $request, WhatsAppService $waService)
    {
        $user = $request->user();

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:150'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_district' => ['required', 'string', 'max:120'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_note' => ['nullable', 'string', 'max:255'],
            'shipping_method' => ['required', 'in:kurir_toko,ambil_ditempat,ekspedisi'],
            'payment_method' => ['required', 'in:transfer_bank,qris,cod'],
            'order_note' => ['nullable', 'string', 'max:500'],
        ]);

        $items = CartItem::with('product')->where('user_id', $user->id)->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $shippingMethods = Order::shippingMethods();
        $shippingCost = (int) ($shippingMethods[$data['shipping_method']]['cost'] ?? 0);

        $order = DB::transaction(function () use ($user, $data, $items, $shippingCost) {
            $subtotal = 0;
            $totalCost = 0;

            foreach ($items as $cartItem) {
                $product = $cartItem->product()->lockForUpdate()->first();
                if (!$product || !$product->is_active) {
                    abort(422, 'Salah satu produk tidak lagi tersedia.');
                }
                if ($product->stock < $cartItem->quantity) {
                    abort(422, "Stok produk {$product->name} tidak mencukupi (tersisa {$product->stock}).");
                }
            }

            $orderCode = 'ATF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => $user->id,
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_district' => $data['shipping_district'],
                'shipping_city' => $data['shipping_city'],
                'shipping_note' => $data['shipping_note'] ?? null,
                'shipping_method' => $data['shipping_method'],
                'payment_method' => $data['payment_method'],
                'order_note' => $data['order_note'] ?? null,
                'subtotal' => 0,
                'shipping_cost' => $shippingCost,
                'total_amount' => 0,
                'total_cost' => 0,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($items as $cartItem) {
                $product = $cartItem->product;
                $unitPrice = (int) $product->price + (int) $cartItem->size_price_delta;
                $unitCost = (int) $product->cost_price + (int) round($cartItem->size_price_delta * 0.45);
                $lineSubtotal = $unitPrice * $cartItem->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'unit_price' => $unitPrice,
                    'unit_cost' => $unitCost,
                    'size' => $cartItem->size,
                    'ribbon_color' => $cartItem->ribbon_color,
                    'greeting_card_note' => $cartItem->greeting_card_note,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $lineSubtotal,
                ]);

                $product->decrement('stock', $cartItem->quantity);
                $product->increment('sold_count', $cartItem->quantity);

                $subtotal += $lineSubtotal;
                $totalCost += $unitCost * $cartItem->quantity;
            }

            $order->update([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + $shippingCost,
                'total_cost' => $totalCost,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $user->id,
                'from_status' => null,
                'to_status' => Order::STATUS_PENDING,
                'note' => 'Pesanan dibuat oleh pelanggan via Checkout.',
                'whatsapp_notified' => true,
            ]);

            // Save latest shipping details to user profile if empty
            if (!$user->address) {
                $user->update([
                    'phone' => $user->phone ?: $data['recipient_phone'],
                    'address' => $data['shipping_address'],
                    'district' => $data['shipping_district'],
                    'city' => $data['shipping_city'],
                    'address_note' => $data['shipping_note'] ?? null,
                ]);
            }

            CartItem::where('user_id', $user->id)->delete();

            return $order;
        });

        // Trigger WhatsApp API Invoice Notification
        $waLog = $waService->sendCheckoutInvoice($order);
        $waConfirmUrl = $waService->buildDirectChatUrl(
            $waService->renderTemplate('wa_template_checkout', $order)
        );

        return redirect()->route('account.orders.show', $order)
            ->with('success', 'Pesanan ' . $order->order_code . ' berhasil dibuat! Rincian tagihan telah diproses ke WhatsApp API (' . strtoupper($waLog->status) . ').')
            ->with('wa_confirm_url', $waConfirmUrl);
    }
}
