@extends('layouts.dashboard')
@section('title', 'Statistik & Analitik Bisnis (Pengelola)')
@section('page_title', 'Dashboard Analitik Bisnis')
@section('page_subtitle', 'Ringkasan finansial, laba bersih, tren penjualan harian/bulanan/tahunan, dan performa produk.')

@section('content')
<div class="space-y-6">
    <!-- Financial & Business KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Penjualan (Omzet)</p>
            <p class="text-2xl font-bold text-stone-900 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-500 mt-1">Rata-rata/transaksi: Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Estimasi Laba Bersih</p>
            <p class="text-2xl font-bold text-emerald-700 mt-2">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-800/80 mt-1">Margin keuntungan: <strong>{{ $profitMargin }}%</strong></p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Pesanan</p>
            <p class="text-2xl font-bold text-stone-900 mt-2">{{ $totalOrders }}</p>
            <p class="text-xs text-stone-500 mt-1">{{ $completedOrders }} pesanan berstatus Selesai</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Pelanggan & Staf</p>
            <p class="text-2xl font-bold text-stone-900 mt-2">{{ $totalCustomers }}</p>
            <p class="text-xs text-stone-500 mt-1">Pelanggan aktif • {{ $totalStaff }} akun staf</p>
        </div>
    </div>

    <!-- Interactive Sales & Profit Chart -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="font-bold text-stone-900 text-base">Grafik Penjualan & Laba Bersih</h2>
                <p class="text-xs text-stone-500">Bandingkan tren omzet dan estimasi laba berdasarkan periode waktu.</p>
            </div>
            <div class="inline-flex rounded-xl bg-stone-100 p-1 text-xs font-semibold">
                <a href="{{ route('owner.analytics', ['period' => 'daily']) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $period === 'daily' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:text-stone-900' }}">Harian (14 Hari)</a>
                <a href="{{ route('owner.analytics', ['period' => 'monthly']) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $period === 'monthly' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:text-stone-900' }}">Bulanan (12 Bulan)</a>
                <a href="{{ route('owner.analytics', ['period' => 'yearly']) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $period === 'yearly' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:text-stone-900' }}">Tahunan</a>
            </div>
        </div>
        <div class="h-80">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Product Performance: Best-Sellers vs Slow-Moving -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-stone-900 text-sm">🏆 Produk Terlaris (Best-Sellers)</h2>
                <span class="text-xs text-emerald-700 font-semibold">Performa Tinggi</span>
            </div>
            <div class="space-y-3">
                @foreach($bestSellerProducts as $prod)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-stone-50 border border-stone-100">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $prod->image_url }}" class="w-11 h-11 rounded-xl object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-stone-900 truncate">{{ $prod->name }}</p>
                                <p class="text-[11px] text-stone-500">{{ $prod->category->name ?? '' }} • {{ $prod->formatted_price }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">
                            {{ $prod->sold_count }} terjual
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-stone-900 text-sm">📉 Produk Kurang Diminati (Perlu Promosi)</h2>
                <span class="text-xs text-amber-700 font-semibold">Evaluasi Katalog</span>
            </div>
            <div class="space-y-3">
                @foreach($slowMovingProducts as $prod)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-stone-50 border border-stone-100">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $prod->image_url }}" class="w-11 h-11 rounded-xl object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-stone-900 truncate">{{ $prod->name }}</p>
                                <p class="text-[11px] text-stone-500">Stok: {{ $prod->stock }} • {{ $prod->formatted_price }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold shrink-0">
                            {{ $prod->sold_count }} terjual
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Order Status Breakdown -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="font-bold text-stone-900 text-sm">Distribusi Status Seluruh Pesanan</h2>
            <a href="{{ route('owner.reports.index') }}" class="text-xs font-semibold text-cream-700 hover:underline">Buka Laporan & Ekspor PDF/Excel →</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($statusBreakdown as $item)
                <div class="p-4 rounded-xl border {{ $item['meta']['badge'] }}">
                    <p class="text-xs font-semibold">{{ $item['meta']['emoji'] }} {{ $item['meta']['label'] }}</p>
                    <p class="text-2xl font-bold mt-1">{{ $item['count'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Omzet Penjualan (Rp)',
                    data: @json($chartRevenue),
                    backgroundColor: 'rgba(184, 150, 104, 0.75)',
                    borderColor: '#9B784D',
                    borderWidth: 1,
                    borderRadius: 6,
                },
                {
                    label: 'Estimasi Laba Bersih (Rp)',
                    data: @json($chartProfit),
                    type: 'line',
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.12)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
@endpush
