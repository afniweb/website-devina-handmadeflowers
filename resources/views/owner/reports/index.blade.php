@extends('layouts.dashboard')
@section('title', 'Laporan Transaksi & Ekspor')
@section('page_title', 'Laporan Transaksi, Pendapatan & Arsip')
@section('page_subtitle', 'Eksklusif Pengelola: filter periode, ekspor laporan ke PDF/Excel, serta arsipkan transaksi lama.')

@section('content')
<div class="space-y-6">
    <!-- Filter & Export Actions -->
    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
        <form action="{{ route('owner.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end text-xs">
            <div>
                <label class="block font-semibold text-stone-600 mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $filters['from'] }}" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-stone-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $filters['to'] }}" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-stone-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $k => $m)
                        <option value="{{ $k }}" {{ $filters['status'] === $k ? 'selected' : '' }}>{{ $m['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-stone-600 mb-1">Data Arsip</label>
                <select name="archived" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2">
                    <option value="active" {{ $filters['archived'] === 'active' ? 'selected' : '' }}>Aktif Saja</option>
                    <option value="archived" {{ $filters['archived'] === 'archived' ? 'selected' : '' }}>Arsip Saja</option>
                    <option value="all" {{ $filters['archived'] === 'all' ? 'selected' : '' }}>Semua Data</option>
                </select>
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-semibold">Tampilkan</button>
        </form>

        <div class="mt-4 pt-4 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-stone-500">Periode aktif: <strong>{{ $filters['from'] }}</strong> s/d <strong>{{ $filters['to'] }}</strong> ({{ $summary['total_orders'] }} transaksi)</p>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('owner.reports.pdf', request()->query()) }}"
                   class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Ekspor PDF
                </a>
                <a href="{{ route('owner.reports.excel', request()->query()) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                    Ekspor Excel (.xls)
                </a>
            </div>
        </div>
    </div>

    <!-- Financial Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-4">
            <p class="text-[11px] font-semibold uppercase text-stone-500">Pendapatan Kotor</p>
            <p class="text-xl font-bold text-stone-900 mt-1">Rp {{ number_format($summary['gross_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-4">
            <p class="text-[11px] font-semibold uppercase text-stone-500">Total HPP / Modal</p>
            <p class="text-xl font-bold text-stone-700 mt-1">Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-4">
            <p class="text-[11px] font-semibold uppercase text-emerald-700">Estimasi Laba Bersih</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">Rp {{ number_format($summary['net_profit'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-4">
            <p class="text-[11px] font-semibold uppercase text-stone-500">Pesanan Selesai</p>
            <p class="text-xl font-bold text-stone-900 mt-1">{{ $summary['completed_orders'] }} / {{ $summary['total_orders'] }}</p>
        </div>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3 text-right">Omzet</th>
                        <th class="px-4 py-3 text-right">Laba Bersih</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Arsip</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-5 py-3 font-mono font-bold text-stone-900">{{ $order->order_code }}</td>
                            <td class="px-4 py-3 text-stone-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium text-stone-800">{{ $order->recipient_name }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-emerald-700">
                                {{ $order->status === 'cancelled' ? '-' : 'Rp ' . number_format($order->net_profit, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_meta['badge'] }}">
                                    {{ $order->status_meta['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <form action="{{ route('owner.reports.archive', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold">
                                        {{ $order->is_archived ? 'Pulihkan' : 'Arsipkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-stone-400">Tidak ada transaksi pada periode tersebut.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
