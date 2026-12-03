@extends('layouts.store')
@section('title', ($storeName ?? 'Atelier Fleur') . ' — Butik Bouquet Soft Cream & Putih')

@section('content')
@php
    $hero = $banners->first();
@endphp

<!-- 1. Luxury Editorial Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-[#FDFBF7] via-[#FAF4EA] to-white border-b border-cream-200/80">
    <!-- Subtle Ambient Cream Glow & Decorative Lines -->
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-cream-200/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-0 w-[28rem] h-[28rem] rounded-full bg-cream-300/35 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
            <!-- Left Editorial Copy -->
            <div class="lg:col-span-6 space-y-7">
                <div class="inline-flex items-center gap-3">
                    <span class="w-8 h-[1.5px] bg-cream-500"></span>
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.25em] text-cream-700">
                        {{ $hero->badge_text ?? 'Koleksi Eksklusif • Devina_Handmadeflowers' }}
                    </span>
                </div>

                <h1 class="font-serif text-4xl sm:text-5xl lg:text-[54px] font-semibold text-espresso leading-[1.12] tracking-tight">
                    {{ $hero->title ?? 'Rangkaian Bouquet Elegan untuk Setiap Momen Istimewa' }}
                </h1>

                <p class="text-taupe text-base sm:text-[17px] leading-relaxed max-w-xl font-normal">
                    {{ $hero->subtitle ?? 'Setiap kelopak bunga, cokelat pilihan, dan pita satin dirangkai penuh ketelitian secara handmade untuk merayakan wisuda, ulang tahun, lamaran, dan hari spesial orang tersayang.' }}
                </p>

                <!-- Refined CTAs -->
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-1">
                    <a href="{{ $hero->cta_url ?? route('catalog.index') }}"
                       class="group inline-flex items-center justify-center gap-2.5 px-8 py-3.5 sm:py-4 rounded-full bg-gradient-to-r from-cream-600 to-cream-500 hover:from-cream-700 hover:to-cream-600 text-white font-semibold text-sm shadow-lg shadow-cream-300/70 transition duration-300">
                        <span>{{ $hero->cta_text ?? 'Pesan Sekarang' }}</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    <a href="{{ $waDirectUrl ?? '#' }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 sm:py-4 rounded-full bg-white/90 hover:bg-cream-100 border border-cream-300 text-espresso font-semibold text-sm shadow-sm transition duration-300">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></span>
                        <span>Konsultasi Custom via WA</span>
                    </a>
                </div>
            </div>

            <!-- Right Aesthetic Boutique Showcase Frame -->
            <div class="lg:col-span-6 flex justify-center lg:justify-end pb-4 sm:pb-0">
                <div class="relative w-full max-w-[360px] sm:max-w-[460px] lg:max-w-[500px]">
                    <!-- Offset Decorative Gold-Cream Hairline Frame -->
                    <div class="hidden sm:block absolute -top-4 -right-4 w-full h-full rounded-t-[11rem] rounded-b-[2.25rem] border border-cream-400/70 pointer-events-none"></div>

                    <!-- Main Arched Portrait Image Frame -->
                    <div class="relative rounded-t-[7.5rem] sm:rounded-t-[11rem] rounded-b-[2rem] sm:rounded-b-[2.25rem] p-2 sm:p-2.5 bg-white border border-cream-200 shadow-2xl shadow-cream-300/50">
                        <div class="rounded-t-[7rem] sm:rounded-t-[10.4rem] rounded-b-[1.6rem] sm:rounded-b-[1.8rem] overflow-hidden bg-cream-100 aspect-[4/4.25]">
                            <img src="{{ $hero ? $hero->image_url : asset('images/bouquets/hero-devina.jpg') }}"
                                 alt="{{ $hero->title ?? 'Devina_Handmadeflowers Bouquet' }}"
                                 class="w-full h-full object-cover object-center hover:scale-[1.03] transition duration-700">
                        </div>
                    </div>

                    <!-- Top-Right Floating Pill -->
                    <div class="hidden sm:flex items-center gap-2 absolute top-8 -right-6 bg-white/95 backdrop-blur-md border border-cream-200 rounded-full px-4 py-2 shadow-lg">
                        <span class="text-amber-500 text-xs">★★★★★</span>
                        <span class="text-[11px] font-semibold text-espresso">Pilihan Favorit</span>
                    </div>

                    <!-- Bottom-Left Floating Brand Card -->
                    <div class="flex items-center gap-3 absolute -bottom-5 left-3 right-3 sm:right-auto sm:-left-6 bg-white/95 backdrop-blur-md border border-cream-200 rounded-2xl px-3.5 sm:px-4 py-2.5 sm:py-3 shadow-xl">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full overflow-hidden border border-cream-300 bg-cream-50 shrink-0">
                            <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers" class="w-full h-full object-cover scale-125">
                        </div>
                        <div class="min-w-0">
                            <p class="font-serif text-xs sm:text-sm font-semibold text-espresso leading-tight truncate">{{ $storeName ?? 'Devina_Handmadeflowers' }}</p>
                            <p class="text-[10px] sm:text-[11px] text-taupe mt-0.5 truncate">Buka Setiap Hari • 08.00 – 22.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Kategori Unggulan (Circular Grid) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Pilihan Acara Spesial</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso mt-2">Kategori Unggulan</h2>
        <p class="text-sm text-taupe mt-2">Temukan gaya rangkaian yang paling sesuai dengan momen istimewa Anda.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 sm:gap-5">
        @foreach($featuredCategories as $category)
            <a href="{{ route('catalog.index', ['kategori' => $category->slug]) }}"
               class="group flex flex-col items-center text-center p-3.5 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-cream-200/80 hover:border-cream-400 hover:shadow-md transition">
                <div class="w-20 h-20 sm:w-24 sm:h-24 lg:w-28 lg:h-28 rounded-full overflow-hidden border-4 border-cream-100 group-hover:border-cream-300 shadow-sm mb-3 sm:mb-4 transition">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <h3 class="font-serif text-sm sm:text-base font-semibold text-espresso group-hover:text-cream-700 transition leading-snug">{{ $category->name }}</h3>
                <p class="text-[11px] sm:text-xs text-taupe mt-1 line-clamp-2 hidden sm:block">{{ $category->description }}</p>
            </a>
        @endforeach
    </div>
</section>

<!-- 3. Produk Terlaris (Best Sellers) -->
<section class="bg-cream-100/70 border-y border-cream-200/80 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Favorit Pelanggan</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso mt-1.5">Produk Terlaris</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cream-700 hover:text-espresso transition">
                <span>Lihat Semua Katalog</span>
                <span>→</span>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6">
            @foreach($bestSellers as $product)
                @php
                    $waOrderText = "Halo {$storeName}, saya tertarik memesan *{$product->name}* ({$product->formatted_price}). Apakah tersedia hari ini?";
                    $waProductUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', \App\Models\Setting::getValue('wa_store_phone', '6281234567890')) . '?text=' . rawurlencode($waOrderText);
                @endphp
                <div class="bg-white rounded-xl border border-cream-200/90 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-cream-50">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-white/95 text-espresso text-[11px] font-semibold shadow-sm border border-cream-200">
                                {{ $product->category->name ?? 'Bouquet' }}
                            </span>
                            @if($product->is_best_seller)
                                <span class="px-2.5 py-1 rounded-full bg-cream-500 text-white text-[11px] font-semibold shadow-sm">
                                    Best Seller
                                </span>
                            @endif
                        </div>
                        @if($product->stock <= 0)
                            <div class="absolute inset-0 bg-white/70 flex items-center justify-center">
                                <span class="px-4 py-1.5 rounded-full bg-espresso text-white text-xs font-semibold">Stok Habis</span>
                            </div>
                        @endif
                    </a>

                    <div class="p-4 flex-1 flex flex-col">
                        <div class="flex items-center justify-between text-[11px] text-taupe mb-1">
                            <span>★ {{ number_format($product->rating_avg, 1) }}</span>
                            <span>Terjual {{ $product->sold_count }}</span>
                        </div>
                        <a href="{{ route('catalog.show', $product->slug) }}" class="font-serif text-base font-semibold text-espresso hover:text-cream-700 line-clamp-2 leading-snug">
                            {{ $product->name }}
                        </a>
                        @if($product->has_price)
                            <p class="text-sm font-bold text-cream-700 mt-2">{{ $product->formatted_price }}</p>
                        @endif

                        <div class="mt-auto pt-4 space-y-2">
                            @if($product->has_price)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="size" value="Standar">
                                    <input type="hidden" name="ribbon_color" value="Sesuai foto">
                                    <button type="submit" {{ $product->stock < 1 ? 'disabled' : '' }}
                                            class="w-full py-2.5 rounded-xl bg-cream-200/80 hover:bg-cream-500 hover:text-white text-espresso text-xs font-semibold transition disabled:opacity-50">
                                        + Tambah ke Keranjang
                                    </button>
                                </form>
                            @endif
                            <a href="{{ $waProductUrl }}" target="_blank" rel="noopener"
                               class="flex items-center justify-center gap-1.5 w-full py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-xs font-semibold transition">
                                <span>Pesan via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Alur Pemesanan & Integrasi WhatsApp API -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-3xl border border-cream-200 p-8 sm:p-12 shadow-sm">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Transparan & Real-Time</span>
            <h2 class="font-serif text-3xl font-semibold text-espresso mt-2">Pantau Setiap Tahap via WhatsApp</h2>
            <p class="text-sm text-taupe mt-2">Setiap pesanan terhubung otomatis dengan WhatsApp API agar Anda tidak pernah ketinggalan progres bouquet Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach([
                ['no' => '01', 'title' => 'Pilih & Kustomisasi', 'desc' => 'Pilih model bouquet favorit, tulis request warna wrapping/pita, dan pesan kartu ucapan gratis Anda.'],
                ['no' => '02', 'title' => 'Tagihan Otomatis WA', 'desc' => 'Setelah checkout, rincian tagihan & kode pesanan langsung dikirim ke nomor WhatsApp Anda.'],
                ['no' => '03', 'title' => 'Notifikasi Perangkaian', 'desc' => 'Dapatkan kabar instan saat florist mulai merangkai hingga bouquet siap berangkat.'],
                ['no' => '04', 'title' => 'Tiba di Tujuan', 'desc' => 'Kurir toko mengantar bouquet dengan aman sampai status pesanan berubah menjadi Selesai.'],
            ] as $step)
                <div class="p-5 rounded-2xl bg-cream-50 border border-cream-200/80">
                    <span class="inline-block font-serif text-2xl font-bold text-cream-500 mb-3">{{ $step['no'] }}</span>
                    <h3 class="font-semibold text-espresso text-sm mb-1.5">{{ $step['title'] }}</h3>
                    <p class="text-xs text-taupe leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Ulasan Pembeli (Gaya Google Maps - Interaktif) -->
<section id="ulasan-pembeli"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12"
         x-data="{
            showForm: {{ $errors->has('reviewer_name') || $errors->has('rating') || $errors->has('comment') || $errors->has('photo') ? 'true' : 'false' }},
            rating: {{ (int) old('rating', 5) }},
            hoverRating: 0,
            starFilter: 0,
            sortBy: 'newest',
            photoPreview: null,
            lightboxUrl: null,
            ratingLabels: {
                1: 'Sangat Kurang',
                2: 'Kurang',
                3: 'Cukup Baik',
                4: 'Sangat Bagus',
                5: 'Luar Biasa!'
            },
            onPhotoChange(e) {
                const file = e.target.files[0];
                if (!file) { this.photoPreview = null; return; }
                const reader = new FileReader();
                reader.onload = ev => { this.photoPreview = ev.target.result; };
                reader.readAsDataURL(file);
            }
         }">

    <div class="bg-white rounded-3xl border border-cream-200 shadow-sm overflow-hidden">
        <!-- Top Google Maps-Style Rating Overview Header -->
        <div class="p-5 sm:p-8 lg:p-10 bg-gradient-to-br from-white via-[#FDFBF7] to-cream-50/70 border-b border-cream-200/80">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 lg:gap-10">
                <!-- Store Identity & Overall Score -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-7">
                    <div class="text-left sm:text-center sm:min-w-[130px]">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-cream-700 mb-1">Ulasan Pembeli</p>
                        <div class="flex items-baseline sm:justify-center gap-2">
                            <span class="text-5xl sm:text-6xl font-bold text-espresso tracking-tight">
                                {{ $reviewStats['count'] > 0 ? number_format($reviewStats['avg'], 1) : '0.0' }}
                            </span>
                            <span class="text-sm text-taupe font-medium">/ 5</span>
                        </div>
                        <div class="flex items-center sm:justify-center gap-0.5 text-amber-400 text-lg mt-1.5">
                            @for($s = 1; $s <= 5; $s++)
                                <span class="{{ $reviewStats['avg'] >= $s - 0.3 ? 'text-amber-400' : 'text-cream-300' }}">★</span>
                            @endfor
                        </div>
                        <p class="text-xs text-taupe mt-1">{{ $reviewStats['count'] }} ulasan pembeli</p>
                    </div>

                    <!-- 5-to-1 Star Distribution Bars (Google Maps Style) -->
                    <div class="flex-1 min-w-[210px] sm:min-w-[260px] space-y-1.5">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <button type="button"
                                    @click="starFilter = (starFilter === {{ $star }} ? 0 : {{ $star }})"
                                    class="w-full flex items-center gap-2.5 group text-left">
                                <span class="text-xs font-semibold text-espresso w-4 text-right">{{ $star }}</span>
                                <span class="text-amber-400 text-xs">★</span>
                                <div class="flex-1 h-2.5 rounded-full bg-cream-200/80 overflow-hidden">
                                    <div class="h-full rounded-full bg-amber-400 group-hover:bg-amber-500 transition-all duration-300"
                                         style="width: {{ $reviewStats['percentages'][$star] }}%"></div>
                                </div>
                                <span class="text-[11px] text-taupe w-8 text-right tabular-nums">{{ $reviewStats['breakdown'][$star] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Action Buttons (Write Review + Google Maps Link) -->
                <div class="flex flex-col sm:flex-row lg:flex-col items-stretch gap-2.5 lg:min-w-[230px]">
                    <button type="button"
                            @click="showForm = !showForm; if (showForm) $nextTick(() => $refs.reviewFormBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-espresso hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                        </svg>
                        <span x-text="showForm ? 'Tutup Form Ulasan' : 'Tulis Ulasan'"></span>
                    </button>

                    <a href="https://maps.app.goo.gl/XEetHd4w4oLbb6eh7?g_st=a" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-cream-100 border border-cream-300 text-espresso text-xs font-semibold transition">
                        <svg class="w-4 h-4 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/>
                        </svg>
                        <span>Lihat Lokasi di Google Maps ↗</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Inline Success Feedback inside Reviews Section -->
        @if(session('review_success'))
            <div class="mx-5 sm:mx-8 lg:mx-10 mt-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-900 flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('review_success') }}</span>
            </div>
        @endif

        <!-- Inline Interactive Review Composer (Always accessible by buyers) -->
        <div x-show="showForm" x-transition x-ref="reviewFormBox"
             class="p-5 sm:p-8 bg-cream-50/80 border-b border-cream-200">
            <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-cream-200 p-5 sm:p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-espresso">Bagikan Pengalaman Anda</h3>
                        <p class="text-xs text-taupe mt-0.5">Ulasan Anda membantu pembeli lain mengenal kualitas rangkaian {{ $storeName ?? 'Devina_Handmadeflowers' }}.</p>
                    </div>
                    <button type="button" @click="showForm = false" class="text-taupe hover:text-espresso text-lg leading-none px-2">✕</button>
                </div>

                @if($errors->hasAny(['reviewer_name', 'rating', 'comment', 'photo', 'service_tag']))
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800 space-y-1">
                        @foreach($errors->all() as $err)
                            <p>• {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('store-reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Clickable 1-5 Star Rating Picker -->
                    <div class="bg-cream-50 rounded-2xl border border-cream-200 px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-espresso">Beri Rating Bintang *</label>
                            <p class="text-xs text-cream-700 font-semibold mt-0.5" x-text="ratingLabels[hoverRating || rating] || 'Pilih bintang'"></p>
                        </div>
                        <div class="flex items-center gap-1.5" @mouseleave="hoverRating = 0">
                            <input type="hidden" name="rating" :value="rating">
                            <template x-for="star in 5" :key="star">
                                <button type="button"
                                        @click="rating = star"
                                        @mouseenter="hoverRating = star"
                                        class="text-3xl sm:text-4xl leading-none transition-transform hover:scale-110 focus:outline-none"
                                        :class="(hoverRating || rating) >= star ? 'text-amber-400' : 'text-cream-300'"
                                        :aria-label="'Bintang ' + star">
                                    ★
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-espresso mb-1.5">Nama Pembeli *</label>
                            <input type="text" name="reviewer_name" required maxlength="120"
                                   value="{{ old('reviewer_name', auth()->check() ? auth()->user()->name : '') }}"
                                   placeholder="Tulis nama Anda..."
                                   class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-espresso mb-1.5">Kategori Pesanan (Opsional)</label>
                            <select name="service_tag"
                                    class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                                <option value="">— Pilih kategori —</option>
                                @foreach(['Flower Bouquet', 'Snack Bouquet', 'Money Bouquet', 'Bouquet Pita Satin', 'Mahar', 'Seserahan', 'Pelayanan Toko'] as $tag)
                                    <option value="{{ $tag }}" {{ old('service_tag') === $tag ? 'selected' : '' }}>{{ $tag }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Ceritakan Pengalaman Anda *</label>
                        <textarea name="comment" rows="3" required maxlength="1200"
                                  placeholder="Bagaimana hasil rangkaian bouquet, kerapian wrapping, kecepatan respon WA, atau pengirimannya?"
                                  class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">{{ old('comment') }}</textarea>
                    </div>

                    <!-- Optional Photo Upload (Google Maps Style) -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <label class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300 text-xs font-semibold text-espresso cursor-pointer transition w-fit">
                            <svg class="w-4 h-4 text-cream-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                            </svg>
                            <span>Tambah Foto Bouquet (Opsional)</span>
                            <input type="file" name="photo" accept="image/*" @change="onPhotoChange($event)" class="hidden">
                        </label>

                        <button type="submit"
                                class="w-full sm:w-auto px-7 py-2.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                            Posting Ulasan
                        </button>
                    </div>

                    <template x-if="photoPreview">
                        <div class="relative inline-block mt-2">
                            <img :src="photoPreview" alt="Preview foto ulasan" class="w-24 h-24 rounded-xl object-cover border border-cream-300 shadow-sm">
                            <button type="button" @click="photoPreview = null"
                                    class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-espresso text-white text-xs flex items-center justify-center shadow">✕</button>
                        </div>
                    </template>
                </form>
            </div>
        </div>

        <!-- Filter Bar + Review List -->
        <div class="p-5 sm:p-8 lg:p-10">
            @if($storeReviews->count() > 0)
                <!-- Star Filter Chips (Google Maps Style) -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-cream-100">
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                        <button type="button" @click="starFilter = 0"
                                :class="starFilter === 0 ? 'bg-espresso text-white border-espresso' : 'bg-cream-50 text-espresso border-cream-200 hover:bg-cream-100'"
                                class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition">
                            Semua ({{ $reviewStats['count'] }})
                        </button>
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <button type="button" @click="starFilter = {{ $star }}"
                                    :class="starFilter === {{ $star }} ? 'bg-espresso text-white border-espresso' : 'bg-cream-50 text-espresso border-cream-200 hover:bg-cream-100'"
                                    class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition">
                                {{ $star }} ★ ({{ $reviewStats['breakdown'][$star] }})
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Review Cards Feed -->
                <div class="divide-y divide-cream-100">
                    @foreach($storeReviews as $review)
                        @php
                            $isVoted = in_array($review->id, $votedReviewIds ?? [], true);
                        @endphp
                        <article x-show="starFilter === 0 || starFilter === {{ (int) $review->rating }}"
                                 x-transition
                                 class="py-5 first:pt-0 last:pb-0">
                            <div class="flex items-start gap-3.5 sm:gap-4">
                                <!-- Google Maps-Style Initial Avatar -->
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm shrink-0 shadow-sm {{ $review->avatar_color }}">
                                    {{ $review->initial }}
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h4 class="font-semibold text-sm text-espresso">{{ $review->reviewer_name }}</h4>
                                                @if($review->user_id)
                                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                                        ✓ Pembeli Terverifikasi
                                                    </span>
                                                @endif
                                                @if($review->service_tag)
                                                    <span class="px-2.5 py-0.5 rounded-full bg-cream-100 text-cream-700 text-[10px] font-semibold">
                                                        {{ $review->service_tag }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-amber-400 text-xs tracking-tight">{{ str_repeat('★', $review->rating) }}<span class="text-cream-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                                                <span class="text-[11px] text-taupe">{{ $review->created_at->locale('id')->diffForHumans() }}</span>
                                            </div>
                                        </div>

                                        @if(auth()->check() && auth()->user()->isStaff())
                                            <form action="{{ route('admin.store-reviews.destroy', $review) }}" method="POST"
                                                  onsubmit="return confirm('Hapus ulasan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[11px] text-rose-600 hover:underline font-medium">Hapus</button>
                                            </form>
                                        @endif
                                    </div>

                                    <p class="text-sm text-espresso/90 leading-relaxed mt-2.5 whitespace-pre-line">{{ $review->comment }}</p>

                                    @if($review->photo_url)
                                        <div class="mt-3">
                                            <button type="button" @click="lightboxUrl = @js($review->photo_url)"
                                                    class="group relative inline-block rounded-xl overflow-hidden border border-cream-200 shadow-sm">
                                                <img src="{{ $review->photo_url }}" alt="Foto ulasan {{ $review->reviewer_name }}"
                                                     class="w-28 h-28 sm:w-32 sm:h-32 object-cover group-hover:scale-105 transition">
                                            </button>
                                        </div>
                                    @endif

                                    <!-- Helpful Button (Google Maps Style) -->
                                    <div class="mt-3 flex items-center gap-3"
                                         x-data="{ count: {{ (int) $review->helpful_count }}, voted: {{ $isVoted ? 'true' : 'false' }} }">
                                        <button type="button"
                                                @click="if (!voted) {
                                                    fetch('{{ route('store-reviews.helpful', $review) }}', {
                                                        method: 'POST',
                                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                                    }).then(r => r.json()).then(d => { count = d.helpful_count; voted = true; });
                                                }"
                                                :class="voted ? 'bg-cream-100 border-cream-400 text-espresso' : 'bg-white border-cream-200 text-taupe hover:bg-cream-50 hover:text-espresso'"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-medium transition">
                                            <span>👍</span>
                                            <span>Bermanfaat</span>
                                            <span x-show="count > 0" x-text="'(' + count + ')'" class="font-semibold"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <!-- Clean Empty State Inviting First Buyer Review -->
                <div class="text-center py-8 sm:py-10">
                    <div class="w-14 h-14 rounded-full bg-cream-100 border border-cream-200 flex items-center justify-center mx-auto mb-3 text-2xl text-amber-400">
                        ★
                    </div>
                    <h3 class="font-serif text-lg sm:text-xl font-semibold text-espresso">Jadilah yang Pertama Memberi Ulasan</h3>
                    <p class="text-xs sm:text-sm text-taupe mt-1 max-w-md mx-auto">
                        Sudah pernah memesan bouquet, mahar, atau seserahan di {{ $storeName ?? 'Devina_Handmadeflowers' }}? Bagikan pengalaman & foto Anda langsung di sini.
                    </p>
                    <button type="button" @click="showForm = true"
                            class="mt-4 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition">
                        <span>✎ Tulis Ulasan Sekarang</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Photo Lightbox Modal -->
    <div x-show="lightboxUrl" x-cloak @click="lightboxUrl = null"
         class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative max-w-2xl w-full" @click.stop>
            <button type="button" @click="lightboxUrl = null"
                    class="absolute -top-10 right-0 text-white hover:text-cream-200 text-sm font-semibold">Tutup ✕</button>
            <img :src="lightboxUrl" alt="Foto Ulasan Pembeli" class="w-full max-h-[80vh] object-contain rounded-2xl bg-black">
        </div>
    </div>
</section>
@endsection
