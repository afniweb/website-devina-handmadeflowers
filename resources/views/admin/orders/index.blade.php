@extends('layouts.dashboard')
@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola Pesanan (Order Management)')
@section('page_subtitle', 'Pembaruan status pesanan secara otomatis memicu notifikasi WhatsApp API kepada pelanggan.')

@section('content')
<div class="space-y-5">
    <!-- Status Filter Pills -->
    <div class="flex gap-2 overflow-x-auto pb-2 sm:pb-0 sm:flex-wrap sm:overflow-visible">
        <a href="{{ route('admin.orders.index') }}"
           class="shrink-0 px-4 py-2 rounded-xl text-xs font-semibold border transition {{ !request('status') ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
            Semua ({{ array_sum($statusCounts) }})
        </a>
        @foreach($statuses as $key => $meta)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
               class="shrink-0 px-4 py-2 rounded-xl text-xs font-semibold border transition {{ request('status') === $key ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                {{ $meta['emoji'] }} {{ $meta['label'] }} ({{ $statusCounts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <!-- Search Bar -->
    <form action="{{ route('admin.orders.index') }}" method="GET" class="bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4 flex flex-col sm:flex-row gap-2.5 sm:gap-3 sm:items-center">
        @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan, nama penerima, atau nomor WA..."
               class="w-full sm:flex-1 rounded-xl bg-stone-50 border border-stone-300 px-4 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 sm:flex-none px-5 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">Cari</button>
            @if(request('q') || request('status'))
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl bg-stone-100 text-stone-600 text-xs font-semibold text-center">Reset</a>
            @endif
        </div>
    </form>

    <!-- Mobile Orders Cards -->
    <div class="md:hidden space-y-3">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-mono font-bold text-sm text-stone-900">{{ $order->order_code }}</p>
                        <p class="text-[11px] text-stone-500">{{ $order->created_at->format('d M Y, H:i') }} WIB • {{ $order->items->sum('quantity') }} item</p>
                    </div>
                    <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $order->status_meta['badge'] }}">
                        <span>{{ $order->status_meta['emoji'] }}</span>
                        <span>{{ $order->status_meta['label'] }}</span>
                    </span>
                </div>
                <div class="flex items-center justify-between text-xs pt-2 border-t border-stone-100">
                    <div>
                        <p class="font-semibold text-stone-800">{{ $order->recipient_name }}</p>
                        <p class="text-stone-500">{{ $order->recipient_phone }}</p>
                    </div>
                    <p class="font-bold text-sm text-stone-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center gap-2 pt-2 border-t border-stone-100">
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                class="w-full rounded-lg border border-stone-300 bg-stone-50 text-xs px-2.5 py-2 font-medium text-stone-700">
                            @foreach($statuses as $sKey => $sMeta)
                                <option value="{{ $sKey }}" {{ $order->status === $sKey ? 'selected' : '' }}>
                                    {{ $sMeta['emoji'] }} {{ $sMeta['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="px-4 py-2 rounded-lg bg-stone-900 text-white text-xs font-semibold shrink-0">
                        Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-8 text-center text-xs text-stone-400">Tidak ada pesanan yang cocok dengan filter.</div>
        @endforelse
        <div class="pt-2">{{ $orders->links() }}</div>
    </div>

    <!-- Orders Table (Desktop/Tablet) -->
    <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-5 py-3.5">ID Pesanan</th>
                        <th class="px-4 py-3.5">Nama Pelanggan</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Total Harga</th>
                        <th class="px-4 py-3.5">Status Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs sm:text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-stone-900">{{ $order->order_code }}</p>
                                <p class="text-[11px] text-stone-500">{{ $order->items->sum('quantity') }} item • {{ $order->payment_method_label }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-stone-800">{{ $order->recipient_name }}</p>
                                <p class="text-xs text-stone-500">{{ $order->recipient_phone }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs text-stone-600 whitespace-nowrap">
                                {{ $order->created_at->format('d M Y') }}<br>
                                <span class="text-stone-400">{{ $order->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="px-4 py-4 font-bold text-stone-900 whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $order->status_meta['badge'] }}">
                                    <span>{{ $order->status_meta['emoji'] }}</span>
                                    <span>{{ $order->status_meta['label'] }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="rounded-lg border border-stone-300 bg-stone-50 text-xs px-2 py-1.5 font-medium text-stone-700">
                                            @foreach($statuses as $sKey => $sMeta)
                                                <option value="{{ $sKey }}" {{ $order->status === $sKey ? 'selected' : '' }}>
                                                    {{ $sMeta['emoji'] }} {{ $sMeta['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="px-3 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-700 text-white text-xs font-semibold">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-stone-400">Tidak ada pesanan yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-100">
            {{ $orders->links() }}
        </div>
    </div>

    <p class="text-[11px] text-stone-500">
        Catatan Audit Keuangan: Riwayat pesanan tidak dapat dihapus permanen oleh Admin demi menjaga integritas pembukuan.
    </p>
</div>
@endsection
