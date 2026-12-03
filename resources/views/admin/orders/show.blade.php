@extends('layouts.dashboard')
@section('title', 'Detail Pesanan ' . $order->order_code)
@section('page_title', 'Detail Pesanan ' . $order->order_code)
@section('page_subtitle', 'Perbarui progres pembuatan bouquet dan kirim notifikasi WhatsApp otomatis.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">← Kembali ke Data Pesanan</a>
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_meta['badge'] }}">
                <span>{{ $order->status_meta['emoji'] }}</span>
                <span>{{ $order->status_meta['label'] }}</span>
            </span>
            <a href="{{ $directCustomerWaUrl }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Chat Pelanggan via WhatsApp
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Items & Status Update -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
                <h2 class="font-bold text-stone-800 text-sm mb-4">Daftar Item Bouquet & Kartu Ucapan</h2>
                <div class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <div class="py-4 flex items-start gap-4">
                            <img src="{{ $item->image_url }}" class="w-16 h-16 rounded-xl object-cover border border-stone-200 shrink-0">
                            <div class="flex-1">
                                <p class="font-semibold text-stone-900 text-sm">{{ $item->product_name }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">Request Wrapping: <strong>{{ $item->ribbon_color }}</strong> • Qty: <strong>{{ $item->quantity }}</strong></p>
                                @if($item->greeting_card_note)
                                    <div class="mt-2 p-2.5 rounded-xl bg-cream-50 border border-cream-200 text-xs text-stone-700 italic">
                                        💌 Kartu Ucapan: "{{ $item->greeting_card_note }}"
                                    </div>
                                @endif
                            </div>
                            <div class="text-right text-sm font-bold text-stone-800 whitespace-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 pt-4 mt-2 space-y-1.5 text-sm">
                    <div class="flex justify-between text-stone-500"><span>Subtotal Produk</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-stone-500"><span>Biaya Kirim ({{ $order->shipping_method_label }})</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between font-bold text-stone-900 text-base pt-2 border-t border-stone-200">
                        <span>Total Pembayaran</span><span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Update Status Form + Auto WhatsApp -->
            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm">
                <h2 class="font-bold text-stone-800 text-sm mb-1">Perbarui Status Pesanan & Kirim Notifikasi WhatsApp</h2>
                <p class="text-xs text-stone-500 mb-4">Setiap perubahan status akan langsung memicu pesan WhatsApp otomatis sesuai template yang dikonfigurasi Pengelola.</p>

                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Status Pesanan Baru</label>
                            <select name="status" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2.5 text-sm font-medium">
                                @foreach($statuses as $key => $meta)
                                    <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                                        {{ $meta['emoji'] }} {{ $meta['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Catatan Florist / Kurir (Opsional)</label>
                            <input type="text" name="note" placeholder="Contoh: Kurir berangkat estimasi tiba 15.30 WIB"
                                   class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">
                        Simpan Status & Kirim Notifikasi WA
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Shipping, Timeline & WA Logs -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm text-xs space-y-2">
                <h3 class="font-bold text-stone-800 text-sm mb-2">Info Penerima & Pengiriman</h3>
                <p><span class="text-stone-500">Akun Pemesan:</span> <strong>{{ $order->user->name ?? '-' }}</strong></p>
                <p><span class="text-stone-500">Penerima:</span> <strong>{{ $order->recipient_name }}</strong></p>
                <p><span class="text-stone-500">WhatsApp:</span> <strong>{{ $order->recipient_phone }}</strong></p>
                <p class="text-stone-600 leading-relaxed">{{ $order->shipping_address }}, Kec. {{ $order->shipping_district }}, {{ $order->shipping_city }}</p>
                @if($order->shipping_note) <p class="text-stone-500">Patokan: {{ $order->shipping_note }}</p> @endif
                <p class="pt-2 border-t border-stone-100"><span class="text-stone-500">Metode Bayar:</span> <strong>{{ $order->payment_method_label }}</strong></p>
                @if($order->order_note) <p class="text-stone-500">Catatan: {{ $order->order_note }}</p> @endif
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
                <h3 class="font-bold text-stone-800 text-sm mb-3">Log Notifikasi WhatsApp API</h3>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @forelse($order->whatsappLogs as $log)
                        <div class="p-3 rounded-xl bg-stone-50 border border-stone-200 text-xs">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold uppercase text-stone-700">{{ str_replace('_', ' ', $log->event_type) }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </div>
                            <p class="text-stone-600 whitespace-pre-line text-[11px]">{{ $log->message }}</p>
                            <p class="text-[10px] text-stone-400 mt-1">{{ $log->created_at->format('d M Y H:i') }} • {{ $log->provider }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400">Belum ada log WhatsApp.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
                <h3 class="font-bold text-stone-800 text-sm mb-3">Riwayat Perubahan Status</h3>
                <div class="space-y-2.5 text-xs">
                    @foreach($order->statusHistories as $hist)
                        <div class="border-l-2 border-cream-500 pl-3 py-0.5">
                            <p class="font-semibold text-stone-800">{{ strtoupper($hist->to_status) }}</p>
                            <p class="text-stone-500">{{ $hist->note }}</p>
                            <p class="text-[10px] text-stone-400">{{ $hist->created_at->format('d M Y H:i') }} • {{ $hist->actor->name ?? 'Sistem' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
