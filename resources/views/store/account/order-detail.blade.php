@extends('layouts.store')
@section('title', 'Detail Pesanan ' . $order->order_code . ' — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
@php
    $steps = [
        'pending' => 'Menunggu Konfirmasi',
        'arranging' => 'Sedang Dirangkai',
        'delivering' => 'Dalam Pengiriman',
        'completed' => 'Selesai',
    ];
    $orderIndex = array_search($order->status, array_keys($steps), true);
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12 space-y-5 sm:space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('account.orders') }}" class="text-xs text-cream-700 hover:underline">← Kembali ke Riwayat Pesanan</a>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso mt-1 break-all">Pesanan {{ $order->order_code }}</h1>
            <p class="text-xs text-taupe mt-1">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold border {{ $order->status_meta['badge'] }}">
                <span>{{ $order->status_meta['emoji'] }}</span>
                <span>{{ $order->status_meta['label'] }}</span>
            </span>
            <a href="{{ $waChatOrderUrl }}" target="_blank"
               class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                Hubungi Admin via WA
            </a>
        </div>
    </div>

    <!-- Visual Stepper -->
    @if($order->status !== 'cancelled')
        <div class="bg-white rounded-3xl border border-cream-200 p-6 shadow-sm">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($steps as $key => $label)
                    @php
                        $idx = array_search($key, array_keys($steps), true);
                        $done = $orderIndex !== false && $idx <= $orderIndex;
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $done ? 'bg-cream-600 text-white' : 'bg-cream-100 text-taupe border border-cream-300' }}">
                            {{ $idx + 1 }}
                        </div>
                        <span class="text-xs font-semibold {{ $done ? 'text-espresso' : 'text-taupe' }}">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Items & Greeting Cards -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-cream-200 p-6 shadow-sm space-y-4">
            <h2 class="font-serif text-xl font-semibold text-espresso">Rincian Bouquet & Kartu Ucapan</h2>
            <div class="divide-y divide-cream-100">
                @foreach($order->items as $item)
                    <div class="py-4 flex items-start gap-3 sm:gap-4">
                        <img src="{{ $item->image_url }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl object-cover border border-cream-200 shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <p class="font-semibold text-espresso text-sm break-words">{{ $item->product_name }}</p>
                                <div class="text-left sm:text-right text-sm font-bold text-espresso whitespace-nowrap">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                            <p class="text-xs text-taupe mt-0.5">Request Wrapping: {{ $item->ribbon_color }} • Qty: {{ $item->quantity }}</p>
                            @if($item->greeting_card_note)
                                <div class="mt-2 p-2.5 rounded-xl bg-cream-50 border border-cream-200 text-xs text-espresso italic">
                                    💌 Kartu Ucapan: "{{ $item->greeting_card_note }}"
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-cream-200 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-taupe">
                    <span>Subtotal Produk</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-taupe">
                    <span>Biaya Kirim ({{ $order->shipping_method_label }})</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-espresso text-base pt-2 border-t border-cream-200">
                    <span>Total Pembayaran</span>
                    <span class="text-cream-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping & WhatsApp Notification Logs -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl border border-cream-200 p-6 shadow-sm space-y-2 text-sm">
                <h2 class="font-serif text-lg font-semibold text-espresso mb-3">Alamat & Pembayaran</h2>
                <p><span class="text-taupe">Penerima:</span> <strong class="text-espresso">{{ $order->recipient_name }}</strong></p>
                <p><span class="text-taupe">WhatsApp:</span> <span class="text-espresso">{{ $order->recipient_phone }}</span></p>
                <p class="text-taupe leading-relaxed">{{ $order->shipping_address }}, Kec. {{ $order->shipping_district }}, {{ $order->shipping_city }}</p>
                @if($order->shipping_note)
                    <p class="text-xs text-taupe">Patokan: {{ $order->shipping_note }}</p>
                @endif
                <p class="pt-2 border-t border-cream-100"><span class="text-taupe">Pembayaran:</span> <strong class="text-espresso">{{ $order->payment_method_label }}</strong></p>
                @if($order->order_note)
                    <p class="text-xs text-taupe">Catatan: {{ $order->order_note }}</p>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-cream-200 p-6 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-espresso mb-3">Riwayat Notifikasi WhatsApp</h2>
                <div class="space-y-3">
                    @forelse($order->whatsappLogs as $log)
                        <div class="p-3 rounded-xl bg-cream-50 border border-cream-200 text-xs">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-semibold text-espresso uppercase">{{ str_replace('_', ' ', $log->event_type) }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </div>
                            <p class="text-taupe line-clamp-3 whitespace-pre-line">{{ $log->message }}</p>
                            <p class="text-[10px] text-taupe mt-1">{{ $log->created_at->format('d M Y H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-taupe">Belum ada catatan notifikasi WhatsApp.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
