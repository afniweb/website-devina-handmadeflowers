@extends('layouts.store')
@section('title', 'Riwayat Pesanan Saya — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
    <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Transaksi Pribadi</span>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso mt-1">Riwayat Pesanan Saya</h1>
        </div>
        <a href="{{ route('account.profile') }}" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-white border border-cream-300 text-xs font-semibold text-espresso hover:bg-cream-100">
            Kelola Profil & Alamat
        </a>
    </div>

    <!-- Status Filter Pills -->
    <div class="flex gap-2 overflow-x-auto pb-2 sm:pb-0 sm:flex-wrap sm:overflow-visible mb-5 sm:mb-6">
        <a href="{{ route('account.orders') }}"
           class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ !request('status') ? 'bg-espresso text-white border-espresso' : 'bg-white text-taupe border-cream-200 hover:bg-cream-100' }}">
            Semua Status
        </a>
        @foreach($statuses as $key => $meta)
            <a href="{{ route('account.orders', ['status' => $key]) }}"
               class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ request('status') === $key ? 'bg-espresso text-white border-espresso' : 'bg-white text-taupe border-cream-200 hover:bg-cream-100' }}">
                {{ $meta['emoji'] }} {{ $meta['label'] }}
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-cream-200 p-12 text-center">
            <p class="font-serif text-xl text-espresso">Belum ada transaksi ditemukan</p>
            <p class="text-sm text-taupe mt-1 mb-5">Mulai pesan bouquet pertama Anda untuk momen spesial.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-2.5 rounded-full bg-cream-600 text-white text-xs font-semibold">Belanja Sekarang</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-cream-200 p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono font-bold text-sm text-espresso">{{ $order->order_code }}</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $order->status_meta['badge'] }}">
                                <span>{{ $order->status_meta['emoji'] }}</span>
                                <span>{{ $order->status_meta['label'] }}</span>
                            </span>
                            <span class="text-xs text-taupe">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-sm text-espresso font-medium">
                            {{ $order->items->pluck('product_name')->implode(', ') }}
                        </p>
                        <p class="text-xs text-taupe">
                            Penerima: {{ $order->recipient_name }} • {{ $order->shipping_method_label }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-cream-100">
                        <div class="text-left sm:text-right">
                            <p class="text-[11px] text-taupe">Total Pembayaran</p>
                            <p class="text-base font-bold text-cream-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('account.orders.show', $order) }}"
                           class="px-5 py-2.5 rounded-full bg-cream-100 hover:bg-cream-600 hover:text-white text-espresso text-xs font-semibold border border-cream-300 transition">
                            Detail Pesanan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
