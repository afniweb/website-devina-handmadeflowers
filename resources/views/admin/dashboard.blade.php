@extends('layouts.dashboard')
@section('title', 'Dashboard Operasional')
@section('page_title', 'Dashboard Operasional')
@section('page_subtitle', 'Pantau pesanan harian, status perangkaian bouquet, dan ketersediaan stok secara real-time.')

@section('content')
<div class="space-y-6">
    <!-- Operational KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-sm">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Pesanan Hari Ini</p>
            <p class="text-3xl font-bold text-stone-900 mt-2">{{ $todayOrdersCount }}</p>
            <p class="text-xs text-stone-500 mt-1">Total transaksi masuk hari ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">🟡 Menunggu Konfirmasi</p>
            <p class="text-3xl font-bold text-amber-700 mt-2">{{ $pendingOrdersCount }}</p>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs text-amber-800 hover:underline mt-1 inline-block">Proses pesanan baru →</a>
        </div>

        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-sky-700 uppercase tracking-wider">🔵 Sedang Dirangkai</p>
            <p class="text-3xl font-bold text-sky-700 mt-2">{{ $arrangingOrdersCount }}</p>
            <p class="text-xs text-stone-500 mt-1">{{ $deliveringOrdersCount }} pesanan dalam pengiriman</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-sm">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Katalog & Pelanggan</p>
            <p class="text-3xl font-bold text-stone-900 mt-2">{{ $totalProductsCount }}</p>
            <p class="text-xs text-stone-500 mt-1">{{ $totalCategoriesCount }} kategori • {{ $totalCustomersCount }} pelanggan</p>
        </div>
    </div>

    @if(auth()->user()->isOwner())
        <div class="bg-[#1E1A17] text-cream-100 rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-cream-400 font-semibold">Mode Pengelola (Owner)</p>
                <p class="text-sm mt-0.5">Akses penuh ke Laporan Laba-Rugi, Grafik Harian/Bulanan/Tahunan, Manajemen Staf, & Pengaturan WhatsApp API tersedia di menu Pengelola.</p>
            </div>
            <a href="{{ route('owner.analytics') }}" class="px-4 py-2 rounded-xl bg-cream-400 text-stone-900 text-xs font-bold hover:bg-cream-300 transition">
                Buka Analitik Bisnis →
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                <h2 class="font-bold text-stone-800 text-sm">Pesanan Masuk Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-cream-700 hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-stone-50 text-stone-500 uppercase border-b border-stone-100">
                        <tr>
                            <th class="px-5 py-3">ID Pesanan</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-stone-50/70">
                                <td class="px-5 py-3.5 font-mono font-bold text-stone-800">{{ $order->order_code }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-stone-800">{{ $order->recipient_name }}</p>
                                    <p class="text-[11px] text-stone-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-stone-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $order->status_meta['badge'] }}">
                                        <span>{{ $order->status_meta['emoji'] }}</span>
                                        <span>{{ $order->status_meta['label'] }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 font-semibold text-stone-700">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-stone-400">Belum ada pesanan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock & Recent WA Logs -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-bold text-stone-800 text-sm">Peringatan Stok Menipis (≤ 10)</h2>
                    <a href="{{ route('admin.products.index', ['stock_filter' => 'low']) }}" class="text-xs text-cream-700 hover:underline">Kelola</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($lowStockProducts as $prod)
                        <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-stone-50 border border-stone-100">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-stone-800 truncate">{{ $prod->name }}</p>
                                <p class="text-[11px] text-stone-500">{{ $prod->category->name ?? '' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $prod->stock <= 3 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $prod->stock }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-stone-500">Semua stok produk dalam kondisi aman.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-sm">
                <h2 class="font-bold text-stone-800 text-sm mb-3">Aktivitas WhatsApp API Terbaru</h2>
                <div class="space-y-2.5">
                    @forelse($recentWaLogs as $log)
                        <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-semibold text-stone-700">{{ $log->phone }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-stone-500 mt-1 line-clamp-1">{{ $log->message }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-stone-500">Belum ada log notifikasi WhatsApp.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
