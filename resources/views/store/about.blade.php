@extends('layouts.store')
@section('title', 'Tentang Kami — ' . ($storeName ?? 'Devina_Handmadeflowers'))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14 space-y-8 sm:space-y-10">
    <div class="bg-white rounded-3xl border border-cream-200 overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12 items-center">
        <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col justify-center space-y-4 min-w-0">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Galeri Bouquet</span>
            <h1 class="font-serif text-2xl sm:text-3xl xl:text-[34px] font-semibold text-espresso leading-tight break-words">
                {{ $storeName ?? 'Devina_Handmadeflowers' }}
            </h1>
            <p class="text-sm text-taupe leading-relaxed">
                Kami menghadirkan rangkaian bunga segar, snack bouquet, money bouquet, bouquet pita satin, mahar, hingga seserahan dengan sentuhan elegan bernuansa lembut. Setiap pesanan dikerjakan penuh ketelitian agar momen wisuda, ulang tahun, lamaran, dan pernikahan terasa hangat serta berkesan.
            </p>
            <p class="text-sm text-taupe leading-relaxed">
                Didukung integrasi <strong>WhatsApp API</strong>, pelanggan memperoleh kepastian penuh mulai dari konfirmasi tagihan hingga notifikasi otomatis saat bouquet dirangkai dan dikirim.
            </p>
        </div>
        <div class="lg:col-span-6 p-4 sm:p-6 lg:p-8 bg-cream-50/70 flex items-center justify-center">
            <div class="w-full max-w-[480px] rounded-2xl overflow-hidden border border-cream-200 shadow-sm bg-white">
                <img src="{{ asset('images/toko-devina.jpg') }}" alt="Toko Devina_Handmadeflowers"
                     class="w-full h-auto block object-contain">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-cream-200 p-6 flex flex-col justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-cream-600 mb-2">📍 Lokasi Galeri</p>
                <p class="text-sm text-espresso leading-relaxed">{{ $storeAddress }}</p>
            </div>
            <a href="{{ $storeMapsUrl }}" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300 text-xs font-semibold text-espresso transition">
                <span>🗺️ Buka di Google Maps ↗</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6 space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-cream-600 mb-2">🕒 Jam Operasional</p>
            <p class="text-sm font-semibold text-espresso">{{ $storeHours }}</p>
            <p class="text-xs text-taupe pt-1">Menerima pemesanan online, ambil di tempat, dan pengiriman terjadwal setiap hari.</p>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6 space-y-3">
            <p class="text-xs font-bold uppercase tracking-wider text-cream-600">Kontak & Media Sosial</p>
            <div class="space-y-1.5 text-sm text-espresso">
                <p><strong>WhatsApp:</strong> {{ $storeWaDisplay ?? '081224249843' }}</p>
                <p><strong>Instagram:</strong> <a href="{{ $storeInstagramUrl }}" target="_blank" rel="noopener" class="text-cream-700 hover:underline">@devina_handmadeflowers</a></p>
                <p><strong>Facebook:</strong> <a href="https://www.facebook.com/search/top/?q={{ rawurlencode($storeFacebookName ?? 'Dede Epiiyana III') }}" target="_blank" rel="noopener" class="text-cream-700 hover:underline">{{ $storeFacebookName ?? 'Dede Epiiyana III' }}</a></p>
            </div>
            <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="inline-block px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Chat WhatsApp Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
