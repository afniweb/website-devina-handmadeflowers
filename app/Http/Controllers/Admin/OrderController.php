<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])->where('is_archived', false);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(12)->withQueryString();
        $statuses = Order::statuses();

        $statusCounts = Order::where('is_archived', false)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.orders.index', compact('orders', 'statuses', 'statusCounts'));
    }

    public function show(Order $order, WhatsAppService $waService)
    {
        $order->load(['user', 'items.product', 'statusHistories.actor', 'whatsappLogs']);
        $statuses = Order::statuses();
        $directCustomerWaUrl = $waService->buildDirectChatUrl(
            "Halo {$order->recipient_name}, kami dari tim *Atelier Fleur* terkait pesanan *{$order->order_code}*.",
            $order->recipient_phone
        );

        return view('admin.orders.show', compact('order', 'statuses', 'directCustomerWaUrl'));
    }

    public function updateStatus(Request $request, Order $order, WhatsAppService $waService)
    {
        $this->authorize('updateStatus', $order);

        $data = $request->validate([
            'status' => ['required', 'in:pending,arranging,delivering,completed,cancelled'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $previousStatus = $order->status;
        $newStatus = $data['status'];

        if ($previousStatus === $newStatus) {
            return back()->with('info', 'Status pesanan sudah berada di "' . $order->status_meta['label'] . '".');
        }

        DB::transaction(function () use ($order, $previousStatus, $newStatus, $data, $request) {
            // Restore stock if order transitions to cancelled
            if ($newStatus === Order::STATUS_CANCELLED && $previousStatus !== Order::STATUS_CANCELLED) {
                $order->loadMissing('items');
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update(['status' => $newStatus]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $newStatus,
                'note' => $data['note'] ?: 'Status diperbarui oleh ' . $request->user()->name,
                'whatsapp_notified' => true,
            ]);
        });

        // Automatically trigger WhatsApp API notification on status change
        $waLog = $waService->sendOrderStatusUpdate($order->fresh(), $data['note'] ?? null);

        return back()->with(
            'success',
            'Status pesanan ' . $order->order_code . ' diperbarui menjadi "' . $order->fresh()->status_meta['label'] . '" & notifikasi WhatsApp dikirim (' . strtoupper($waLog->status) . ').'
        );
    }
}
