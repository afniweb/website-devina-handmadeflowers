@extends('layouts.store')
@section('title', 'Checkout Pesanan — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
@php
    $shippingCostsJs = [];
    foreach ($shippingMethods as $key => $meta) {
        $shippingCostsJs[$key] = (int) $meta['cost'];
    }
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12"
     x-data="{
        subtotal: {{ (int) $subtotal }},
        shippingMethod: @js(old('shipping_method', 'kurir_toko')),
        shippingCosts: @js($shippingCostsJs),
        get shippingCost() { return this.shippingCosts[this.shippingMethod] ?? 0; },
        get grandTotal() { return this.subtotal + this.shippingCost; },
        formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
     }">

    <div class="mb-6 sm:mb-8">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Langkah Terakhir</span>
        <h1 class="font-serif text-2xl sm:text-4xl font-semibold text-espresso mt-1">Checkout & Pengiriman</h1>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        @csrf

        <!-- Left: Shipping & Payment Form -->
        <div class="lg:col-span-7 space-y-5 sm:space-y-6">
            <!-- Data Penerima -->
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-4 sm:p-8 shadow-sm space-y-4">
                <h2 class="font-serif text-xl font-semibold text-espresso">1. Data Penerima & Nomor WhatsApp</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Nama Penerima *</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" placeholder="0812xxxxxxxx" required
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                        <p class="text-[11px] text-taupe mt-1">Tagihan & notifikasi progres akan dikirim ke nomor ini.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Alamat Lengkap (Jalan / No. Rumah / Gedung) *</label>
                    <textarea name="shipping_address" rows="2" required
                              class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">{{ old('shipping_address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Kecamatan *</label>
                        <input type="text" name="shipping_district" value="{{ old('shipping_district', $user->district) }}" required
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Kota / Kabupaten *</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Catatan Patokan Lokasi (Opsional)</label>
                    <input type="text" name="shipping_note" value="{{ old('shipping_note', $user->address_note) }}" placeholder="Contoh: Rumah pagar krem sebelah minimarket"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <!-- Opsi Pengiriman -->
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-4 sm:p-8 shadow-sm space-y-4">
                <h2 class="font-serif text-lg sm:text-xl font-semibold text-espresso">2. Opsi Pengiriman</h2>
                <div class="space-y-3">
                    @foreach($shippingMethods as $key => $method)
                        <label @click="shippingMethod = '{{ $key }}'"
                               :class="shippingMethod === '{{ $key }}' ? 'border-cream-600 bg-cream-100/70 ring-1 ring-cream-600' : 'border-cream-200 bg-white hover:bg-cream-50'"
                               class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 sm:gap-4 p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="shipping_method" value="{{ $key }}" x-model="shippingMethod" class="mt-1 text-cream-600 shrink-0">
                                <div>
                                    <p class="text-sm font-semibold text-espresso">{{ $method['label'] }}</p>
                                    <p class="text-xs text-taupe mt-0.5">{{ $method['desc'] }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-cream-700 whitespace-nowrap pl-6 sm:pl-0">
                                {{ $method['cost'] > 0 ? 'Rp ' . number_format($method['cost'], 0, ',', '.') : 'Gratis' }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Metode Pembayaran & Catatan -->
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-4 sm:p-8 shadow-sm space-y-4">
                <h2 class="font-serif text-lg sm:text-xl font-semibold text-espresso">3. Metode Pembayaran & Catatan Khusus</h2>
                <div class="space-y-2.5">
                    @foreach($paymentMethods as $key => $label)
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-cream-200 hover:bg-cream-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method', 'transfer_bank') === $key ? 'checked' : '' }} class="text-cream-600">
                            <span class="text-sm font-medium text-espresso">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="p-3.5 rounded-xl bg-cream-50 border border-cream-200 text-xs text-taupe">
                    <strong class="text-espresso">Info Rekening Toko:</strong> {{ $bankInfo }}
                </div>

                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Catatan Khusus Pesanan (Jadwal Jam Kirim / Permintaan Lain)</label>
                    <textarea name="order_note" rows="2" placeholder="Contoh: Tolong dikirim besok sekitar jam 10.00 WIB"
                              class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">{{ old('order_note') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary & Big WhatsApp Confirm Button -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-4 sm:p-8 shadow-sm lg:sticky lg:top-24 space-y-5">
                <h2 class="font-serif text-xl font-semibold text-espresso">Ringkasan Pesanan</h2>

                <div class="divide-y divide-cream-100 max-h-72 overflow-y-auto pr-1">
                    @foreach($items as $item)
                        <div class="py-3 flex items-start gap-3">
                            <img src="{{ $item->product->image_url }}" class="w-14 h-14 rounded-xl object-cover border border-cream-200 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-espresso truncate">{{ $item->product->name }}</p>
                                <p class="text-[11px] text-taupe">Request Wrapping: {{ $item->ribbon_color }} • x{{ $item->quantity }}</p>
                                @if($item->greeting_card_note)
                                    <p class="text-[11px] text-taupe italic truncate">Kartu: "{{ $item->greeting_card_note }}"</p>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-espresso whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-cream-200 pt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-taupe">
                        <span>Harga Produk</span>
                        <span class="font-semibold text-espresso" x-text="formatRp(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-taupe">
                        <span>Biaya Kirim</span>
                        <span class="font-semibold text-espresso" x-text="shippingCost > 0 ? formatRp(shippingCost) : 'Gratis'"></span>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-cream-200">
                        <span class="font-bold text-espresso">Total Pembayaran</span>
                        <span class="text-xl font-bold text-cream-700" x-text="formatRp(grandTotal)"></span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-4 px-5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg shadow-emerald-200/70 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.489 2.02 12.011c0 1.763.461 3.485 1.337 5.002L2 22l5.125-1.344a9.974 9.974 0 004.906 1.292h.004c5.521 0 10.011-4.49 10.011-10.012C22.046 6.489 17.554 2 12.031 2z"/></svg>
                    <span>Konfirmasi Pesanan & Kirim ke WhatsApp</span>
                </button>

                <p class="text-[11px] text-center text-taupe leading-relaxed">
                    Transaksi akan disimpan aman ke sistem dan rincian tagihan langsung diproses ke nomor WhatsApp Anda melalui WhatsApp API Gateway.
                </p>
            </div>
        </div>
    </form>
</div>
@endsection
