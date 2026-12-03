<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi — {{ $storeName }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #292524; }
        .header { border-bottom: 2px solid #B89668; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #332922; }
        .header p { margin: 3px 0 0; color: #78716c; font-size: 10px; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #e7e5e4; padding: 8px 10px; background: #faf6ee; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #332922; color: #fff; text-align: left; padding: 7px 8px; font-size: 10px; }
        table.data td { border-bottom: 1px solid #e7e5e4; padding: 6px 8px; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $storeName }} — Laporan Transaksi & Pendapatan</h1>
        <p>{{ $storeAddress }} | Periode: {{ $filters['from'] }} s/d {{ $filters['to'] }} | Dicetak: {{ now()->format('d M Y H:i') }} WIB</p>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Pesanan:</strong><br>{{ $summary['total_orders'] }} transaksi ({{ $summary['completed_orders'] }} selesai)</td>
            <td><strong>Pendapatan Kotor:</strong><br>Rp {{ number_format($summary['gross_revenue'], 0, ',', '.') }}</td>
            <td><strong>Total Modal (HPP):</strong><br>Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}</td>
            <td><strong>Estimasi Laba Bersih:</strong><br>Rp {{ number_format($summary['net_profit'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Kode Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th class="right">Subtotal</th>
                <th class="right">Ongkir</th>
                <th class="right">Total</th>
                <th class="right">Laba Bersih</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ $order->recipient_name }}</td>
                    <td>{{ $order->payment_method_label }}</td>
                    <td>{{ $order->status_meta['label'] }}</td>
                    <td class="right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="right">{{ $order->status === 'cancelled' ? '-' : 'Rp ' . number_format($order->net_profit, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
