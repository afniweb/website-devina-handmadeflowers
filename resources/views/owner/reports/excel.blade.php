<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h3>{{ $storeName }} — Laporan Transaksi & Pendapatan ({{ $filters['from'] }} s/d {{ $filters['to'] }})</h3>
    <table border="1">
        <thead>
            <tr style="background:#332922;color:#ffffff;font-weight:bold;">
                <th>Kode Pesanan</th>
                <th>Tanggal</th>
                <th>Nama Penerima</th>
                <th>No. WhatsApp</th>
                <th>Metode Kirim</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th>Subtotal (Rp)</th>
                <th>Ongkir (Rp)</th>
                <th>Total (Rp)</th>
                <th>Modal/HPP (Rp)</th>
                <th>Laba Bersih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $order->recipient_name }}</td>
                    <td>'{{ $order->recipient_phone }}</td>
                    <td>{{ $order->shipping_method_label }}</td>
                    <td>{{ $order->payment_method_label }}</td>
                    <td>{{ $order->status_meta['label'] }}</td>
                    <td>{{ $order->subtotal }}</td>
                    <td>{{ $order->shipping_cost }}</td>
                    <td>{{ $order->total_amount }}</td>
                    <td>{{ $order->total_cost }}</td>
                    <td>{{ $order->status === 'cancelled' ? 0 : $order->net_profit }}</td>
                </tr>
            @endforeach
            <tr style="font-weight:bold;background:#FAF6EE;">
                <td colspan="7">TOTAL RINGKASAN</td>
                <td>{{ $summary['product_subtotal'] }}</td>
                <td>{{ $summary['shipping_total'] }}</td>
                <td>{{ $summary['gross_revenue'] }}</td>
                <td>{{ $summary['total_cost'] }}</td>
                <td>{{ $summary['net_profit'] }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
