@extends('layouts.store')
@section('title', 'Katalog Bouquet — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
<div class="bg-cream-100/80 border-b border-cream-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Koleksi Lengkap</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso mt-1">
            {{ $activeCategory ? $activeCategory->name : 'Katalog Bouquet' }}
        </h1>
        <p class="text-sm text-taupe mt-2 max-w-2xl">
            {{ $activeCategory->description ?? 'Jelajahi koleksi bunga segar, snack bouquet, money bouquet, hingga custom bouquet bernuansa soft cream dan putih.' }}
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10" x-data="{ filterOpen: false }">
    <!-- Mobile Quick Category Strip & Filter Toggle -->
    <div class="lg:hidden mb-6 space-y-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('catalog.index') }}"
               class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition {{ !request('kategori') ? 'bg-espresso text-white border-espresso' : 'bg-white text-espresso border-cream-300' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog.index', ['kategori' => $cat->slug]) }}"
                   class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition {{ request('kategori') === $cat->slug ? 'bg-espresso text-white border-espresso' : 'bg-white text-espresso border-cream-300' }}">
                    {{ $cat->name }} ({{ $cat->products_count }})
                </a>
            @endforeach
        </div>
        <button type="button" @click="filterOpen = !filterOpen"
                class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl bg-white border border-cream-300 text-xs font-semibold text-espresso shadow-sm">
            <span>🔍 Filter Pencarian, Harga & Urutkan</span>
            <span x-text="filterOpen ? 'Tutup ▲' : 'Buka ▼'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Sidebar Filters (Always visible on Desktop, collapsible on Mobile/Tablet) -->
        <aside class="lg:col-span-3" :class="filterOpen ? 'block' : 'hidden lg:block'">
            <form action="{{ route('catalog.index') }}" method="GET" class="bg-white rounded-2xl border border-cream-200 p-5 space-y-6 sticky top-24 shadow-sm">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2">Pencarian</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama bouquet..."
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2.5">Kategori</label>
                    <div class="space-y-1.5 text-sm">
                        <a href="{{ route('catalog.index') }}"
                           class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ !request('kategori') ? 'bg-cream-100 font-semibold text-espresso' : 'text-taupe hover:bg-cream-50 hover:text-espresso' }}">
                            <span class="flex items-center gap-2.5">
                                <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 {{ !request('kategori') ? 'border-cream-600' : 'border-cream-300' }}">
                                    @if(!request('kategori'))
                                        <span class="w-2 h-2 rounded-full bg-cream-600"></span>
                                    @endif
                                </span>
                                <span>Semua Kategori</span>
                            </span>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('catalog.index', ['kategori' => $cat->slug]) }}"
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request('kategori') === $cat->slug ? 'bg-cream-100 font-semibold text-espresso' : 'text-taupe hover:bg-cream-50 hover:text-espresso' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 {{ request('kategori') === $cat->slug ? 'border-cream-600' : 'border-cream-300' }}">
                                        @if(request('kategori') === $cat->slug)
                                            <span class="w-2 h-2 rounded-full bg-cream-600"></span>
                                        @endif
                                    </span>
                                    <span>{{ $cat->name }}</span>
                                </span>
                                <span class="text-xs text-taupe">{{ $cat->products_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2">Rentang Harga (Rp)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_harga" value="{{ request('min_harga') }}" placeholder="Min" min="0"
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-cream-400">
                        <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="Maks" min="0"
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-cream-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-espresso mb-2">Urutkan</label>
                    <select name="urutkan" onchange="this.form.submit()" class="w-full rounded-xl bg-cream-50 border border-cream-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                        <option value="terlaris" {{ $sort === 'terlaris' ? 'selected' : '' }}>Paling Laris</option>
                        <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-cream-600 hover:bg-cream-700 text-white text-xs font-semibold transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('catalog.index') }}" class="px-3.5 py-2.5 rounded-xl bg-cream-100 hover:bg-cream-200 text-espresso text-xs font-semibold transition">
                        Reset
                    </a>
                </div>
            </form>
        </aside>

        <!-- Product Grid -->
        <div class="lg:col-span-9">
            <div class="flex items-center justify-between mb-6 text-xs text-taupe">
                <span>Menampilkan <strong class="text-espresso">{{ $products->count() }}</strong> dari <strong class="text-espresso">{{ $products->total() }}</strong> bouquet</span>
                @if(request('q'))
                    <span>Kata kunci: <strong class="text-espresso">"{{ request('q') }}"</strong></span>
                @endif
            </div>

            @if($products->isEmpty())
                <div class="bg-white rounded-3xl border border-cream-200 p-12 text-center">
                    <p class="font-serif text-xl text-espresso mb-2">Bouquet belum ditemukan</p>
                    <p class="text-sm text-taupe mb-6">Coba ubah kata kunci pencarian atau rentang harga filter Anda.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-2.5 rounded-full bg-cream-600 text-white text-xs font-semibold">Lihat Semua Produk</a>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3.5 sm:gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-xl border border-cream-200/90 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                            <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-cream-50">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-espresso text-[11px] font-semibold border border-cream-200">
                                    {{ $product->category->name ?? 'Bouquet' }}
                                </span>
                                @if($product->stock <= 5 && $product->stock > 0)
                                    <span class="absolute bottom-3 right-3 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-semibold">
                                        Sisa {{ $product->stock }}
                                    </span>
                                @endif
                            </a>
                            <div class="p-4 flex-1 flex flex-col">
                                <div class="flex items-center justify-between text-[11px] text-taupe mb-1">
                                    <span>★ {{ number_format($product->rating_avg, 1) }}</span>
                                    <span>Terjual {{ $product->sold_count }}</span>
                                </div>
                                <a href="{{ route('catalog.show', $product->slug) }}" class="font-serif text-base font-semibold text-espresso hover:text-cream-700 leading-snug">
                                    {{ $product->name }}
                                </a>
                                <p class="text-xs text-taupe mt-1.5 line-clamp-2">{{ $product->short_description }}</p>
                                @if($product->has_price)
                                    <p class="text-base font-bold text-cream-700 mt-3">{{ $product->formatted_price }}</p>
                                @endif

                                @if(auth()->check() && auth()->user()->isStaff())
                                    <form action="{{ route('admin.products.quick-stock', $product) }}" method="POST"
                                          class="mt-2.5 p-2 rounded-xl bg-cream-50 border border-cream-200 flex items-center gap-1.5">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="stock" value="{{ $product->stock }}">
                                        <span class="text-[11px] font-semibold text-taupe">Rp</span>
                                        <input type="number" name="price" value="{{ $product->price }}" min="0" step="1000"
                                               class="w-full min-w-0 rounded-lg bg-white border border-cream-300 px-2 py-1 text-xs font-semibold text-espresso">
                                        <button type="submit" class="shrink-0 px-2.5 py-1 rounded-lg bg-espresso hover:bg-cream-700 text-white text-[11px] font-semibold">
                                            Ubah
                                        </button>
                                    </form>
                                @endif

                                <div class="mt-auto pt-4 flex gap-2">
                                    <a href="{{ route('catalog.show', $product->slug) }}"
                                       class="flex-1 text-center py-2.5 rounded-xl bg-cream-500 hover:bg-cream-600 text-white text-xs font-semibold transition">
                                        {{ $product->has_price ? 'Kustomisasi & Pesan' : 'Lihat Detail & Tanya WA' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
