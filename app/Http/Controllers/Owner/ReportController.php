<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $statuses = Order::statuses();

        return view('owner.reports.index', compact('orders', 'summary', 'filters', 'statuses'));
    }

    public function exportPdf(Request $request)
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $storeName = Setting::getValue('store_name', 'Atelier Fleur');
        $storeAddress = Setting::getValue('store_address', '');

        $pdf = Pdf::loadView('owner.reports.pdf', compact('orders', 'summary', 'filters', 'storeName', 'storeAddress'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-transaksi-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        [$orders, $summary, $filters] = $this->buildReportData($request);
        $storeName = Setting::getValue('store_name', 'Atelier Fleur');

        $filename = 'laporan-transaksi-' . now()->format('Ymd-His') . '.xls';
        $html = view('owner.reports.excel', compact('orders', 'summary', 'filters', 'storeName'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function toggleArchive(Order $order)
    {
        $this->authorize('archive', $order);
        $order->update(['is_archived' => !$order->is_archived]);

        return back()->with(
            'success',
            'Pesanan ' . $order->order_code . ' berhasil ' . ($order->is_archived ? 'diarsipkan.' : 'dipulihkan dari arsip.')
        );
    }

    protected function buildReportData(Request $request): array
    {
        $from = $request->input('from', now()->startOfYear()->format('Y-m-d'));
        $to = $request->input('to', now()->format('Y-m-d'));
        $status = $request->input('status', '');
        $archived = $request->input('archived', 'active');

        $query = Order::with(['user', 'items'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($archived === 'archived') {
            $query->where('is_archived', true);
        } elseif ($archived === 'active') {
            $query->where('is_archived', false);
        }

        $orders = $query->latest()->get();

        $validOrders = $orders->where('status', '!=', Order::STATUS_CANCELLED);
        $summary = [
            'total_orders' => $orders->count(),
            'completed_orders' => $orders->where('status', Order::STATUS_COMPLETED)->count(),
            'gross_revenue' => (int) $validOrders->sum('total_amount'),
            'product_subtotal' => (int) $validOrders->sum('subtotal'),
            'shipping_total' => (int) $validOrders->sum('shipping_cost'),
            'total_cost' => (int) $validOrders->sum('total_cost'),
            'net_profit' => max(0, (int) $validOrders->sum('subtotal') - (int) $validOrders->sum('total_cost')),
        ];

        $filters = compact('from', 'to', 'status', 'archived');

        return [$orders, $summary, $filters];
    }
}
