@extends('layouts.store')
@section('title', $product->name . ' — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
@php
    $gallery = $product->gallery_urls;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10"
     x-data="productDetailPage()">

    <!-- Breadcrumb -->
    <nav class="text-xs text-taupe mb-4 sm:mb-6 flex flex-wrap items-center gap-1.5 sm:gap-2">
        <a href="{{ route('home') }}" class="hover:text-espresso">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['kategori' => $product->category->slug ?? '']) }}" class="hover:text-espresso">{{ $product->category->name ?? 'Katalog' }}</a>
        <span>/</span>
        <span class="text-espresso font-medium break-words">{{ $product->name }}</span>
    </nav>

    <!-- 2-Column Product Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-4 sm:p-8 lg:p-10 shadow-sm">
        <!-- Left Column: Photo Gallery -->
        <div class="lg:col-span-6 space-y-4">
            <div class="aspect-square rounded-2xl overflow-hidden bg-cream-50 border border-cream-200">
                <img src="{{ $gallery[0] ?? $product->image_url }}" :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
            @if(count($gallery) > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($gallery as $imgUrl)
                        <button type="button" @click="activeImage = gallery[{{ $loop->index }}]"
                                :class="activeImage === gallery[{{ $loop->index }}] ? 'ring-2 ring-cream-600 border-cream-600' : 'border-cream-200 opacity-75 hover:opacity-100'"
                                class="aspect-square rounded-xl overflow-hidden border bg-cream-50 transition">
                            <img src="{{ $imgUrl }}" alt="Thumbnail" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Column: Interactive Customization & CTAs -->
        <div class="lg:col-span-6 flex flex-col">
            <div class="flex items-center gap-2.5 mb-2">
                <span class="px-3 py-1 rounded-full bg-cream-100 border border-cream-200 text-xs font-semibold text-cream-700">
                    {{ $product->category->name ?? 'Bouquet' }}
                </span>
                @if($product->stock > 0)
                    <span class="text-xs text-emerald-700 font-medium">● Tersedia ({{ $product->stock }} stok)</span>
                @else
                    <span class="text-xs text-rose-600 font-semibold">● Stok Habis</span>
                @endif
            </div>

            <h1 class="font-serif text-2xl sm:text-4xl font-semibold text-espresso leading-tight">{{ $product->name }}</h1>

            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-3 text-xs sm:text-sm">
                <span class="text-amber-500 font-semibold">★ {{ number_format($product->rating_avg, 1) }}</span>
                <span class="text-cream-300">•</span>
                <span class="text-taupe">{{ $product->sold_count }} terjual</span>
            </div>

            @if($product->has_price)
                <div class="mt-4 sm:mt-5 pb-4 sm:pb-5 border-b border-cream-200">
                    <p class="text-2xl sm:text-3xl font-bold text-cream-700" x-text="formatRp(unitPrice)">{{ $product->formatted_price }}</p>
                </div>
            @else
                <div class="mt-4 sm:mt-5 pb-4 border-b border-cream-200">
                    <p class="text-xs text-taupe">Harga menyesuaikan jumlah box & konsep pilihan Anda — silakan konsultasi langsung via WhatsApp.</p>
                </div>
            @endif

            <form action="{{ route('cart.add') }}" method="POST" class="mt-6 space-y-5 flex-1 flex flex-col">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="size" value="Standar">

                <!-- 1. Request Warna Wrapping / Pita (Diisi Pelanggan) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2">Request Warna Wrapping / Pita</label>
                    <input type="text" name="ribbon_color" x-model="wrappingRequest" maxlength="160"
                           placeholder="Contoh: Hitam list emas pita merah, Pink pastel pita krem, atau Sesuai foto"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                    <p class="text-[11px] text-taupe mt-1">Kosongkan jika ingin warna wrapping & pita sama persis seperti foto.</p>
                </div>

                <!-- 2. Catatan Kartu Ucapan -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2">Catatan Kartu Ucapan (Gratis)</label>
                    <textarea name="greeting_card_note" rows="2" x-model="cardNote"
                              placeholder="Contoh: Selamat wisuda! Semoga langkah selanjutnya selalu penuh kebahagiaan. — Dari Raka"
                              class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400"></textarea>
                </div>

                @if($product->has_price)
                    <!-- 4. Quantity Counter -->
                    <div class="flex flex-wrap items-center justify-between gap-3 bg-cream-50 border border-cream-200 rounded-2xl px-4 py-3">
                        <div>
                            <span class="block text-xs font-bold text-espresso">Jumlah Pesanan</span>
                            <span class="text-xs text-taupe">Subtotal: <strong class="text-espresso" x-text="formatRp(totalPrice)">{{ $product->formatted_price }}</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="qty = Math.max(1, qty - 1)"
                                    class="w-9 h-9 rounded-full bg-white border border-cream-300 text-espresso font-bold hover:bg-cream-100">−</button>
                            <input type="number" name="quantity" x-model.number="qty" min="1" :max="maxStock"
                                   class="w-12 text-center bg-transparent font-bold text-sm text-espresso focus:outline-none">
                            <button type="button" @click="qty = Math.min(maxStock, qty + 1)"
                                    class="w-9 h-9 rounded-full bg-white border border-cream-300 text-espresso font-bold hover:bg-cream-100">+</button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 mt-auto">
                        <button type="submit" {{ $product->stock < 1 ? 'disabled' : '' }}
                                class="w-full py-3.5 px-5 rounded-full bg-cream-500 hover:bg-cream-600 text-white text-sm font-semibold shadow-md transition disabled:opacity-50">
                            + Tambah ke Keranjang
                        </button>

                        <a href="https://wa.me/{{ $storePhone }}" :href="waDirectOrderUrl" target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 w-full py-3.5 px-5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-md transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.489 2.02 12.011c0 1.763.461 3.485 1.337 5.002L2 22l5.125-1.344a9.974 9.974 0 004.906 1.292h.004c5.521 0 10.011-4.49 10.011-10.012C22.046 6.489 17.554 2 12.031 2z"/></svg>
                            <span>Pesan Langsung via WhatsApp</span>
                        </a>
                    </div>
                @else
                    <div class="pt-2 mt-auto">
                        <a href="https://wa.me/{{ $storePhone }}" :href="waDirectOrderUrl" target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 w-full py-4 px-6 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-md transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.489 2.02 12.011c0 1.763.461 3.485 1.337 5.002L2 22l5.125-1.344a9.974 9.974 0 004.906 1.292h.004c5.521 0 10.011-4.49 10.011-10.012C22.046 6.489 17.554 2 12.031 2z"/></svg>
                            <span>Konsultasi & Pesan via WhatsApp</span>
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Description -->
    <div class="mt-8 sm:mt-10">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-cream-200 p-5 sm:p-7 shadow-sm">
            <h2 class="font-serif text-xl sm:text-2xl font-semibold text-espresso mb-3 sm:mb-4">Deskripsi Rangkaian</h2>
            <div class="text-sm text-taupe leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-10 sm:mt-14">
            <h2 class="font-serif text-xl sm:text-2xl font-semibold text-espresso mb-4 sm:mb-6">Rekomendasi Serupa</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('catalog.show', $rel->slug) }}" class="bg-white rounded-xl border border-cream-200 overflow-hidden hover:shadow-md transition group">
                        <div class="aspect-square bg-cream-50 overflow-hidden">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                        <div class="p-3 sm:p-4">
                            <h3 class="font-serif text-xs sm:text-sm font-semibold text-espresso line-clamp-1">{{ $rel->name }}</h3>
                            @if($rel->has_price)
                                <p class="text-xs font-bold text-cream-700 mt-1">{{ $rel->formatted_price }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function productDetailPage() {
    return {
        gallery: @json(array_values($gallery)),
        activeImage: @json($gallery[0] ?? $product->image_url),
        basePrice: {{ (int) $product->price }},
        productName: @json($product->name),
        storeName: @json($storeName ?? 'Devina_Handmadeflowers'),
        storePhone: @json($storePhone),
        wrappingRequest: '',
        qty: 1,
        maxStock: {{ max(1, (int) $product->stock) }},
        cardNote: '',
        get unitPrice() { return this.basePrice; },
        get totalPrice() { return this.unitPrice * this.qty; },
        formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
        get waDirectOrderUrl() {
            const wrap = this.wrappingRequest.trim() || 'Sesuai foto';
            let msg = 'Halo ' + this.storeName + ', saya tertarik dengan *' + this.productName + '*:\n'
                + '• Request Tema/Wrapping: ' + wrap + '\n';
            if (this.basePrice > 0) {
                msg += '• Jumlah: ' + this.qty + '\n'
                    + '• Estimasi Total: ' + this.formatRp(this.totalPrice) + '\n';
            }
            if (this.cardNote.trim()) {
                msg += '• Catatan: "' + this.cardNote.trim() + '"\n';
            }
            msg += 'Mohon info detail dan ketersediaannya ya.';
            return 'https://wa.me/' + this.storePhone + '?text=' + encodeURIComponent(msg);
        }
    };
}
</script>
@endpush
