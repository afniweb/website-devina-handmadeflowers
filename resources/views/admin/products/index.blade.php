@extends('layouts.dashboard')
@section('title', 'Kelola Produk & Stok')
@section('page_title', 'Kelola Produk, Harga, Foto & Stok')
@section('page_subtitle', 'Setiap foto, harga, varian ukuran/warna, dan stok yang Anda simpan otomatis tercatat di database & langsung tampil di katalog pelanggan.')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap gap-2 items-center flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama bouquet..."
                   class="w-full lg:w-auto lg:min-w-[200px] rounded-xl bg-white border border-stone-300 px-4 py-2 text-xs sm:text-sm">
            <select name="category_id" class="w-full lg:w-auto rounded-xl bg-white border border-stone-300 px-3 py-2 text-xs sm:text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock_filter" class="w-full lg:w-auto rounded-xl bg-white border border-stone-300 px-3 py-2 text-xs sm:text-sm">
                <option value="">Semua Stok</option>
                <option value="low" {{ request('stock_filter') === 'low' ? 'selected' : '' }}>Stok Menipis (≤ 10)</option>
            </select>
            <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold">Filter</button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl bg-cream-600 hover:bg-cream-700 text-white text-xs font-semibold shadow-sm shrink-0">
            + Tambah Produk Baru
        </a>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($products as $product)
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-sm space-y-3">
                <div class="flex items-start gap-3">
                    <img src="{{ $product->image_url }}" class="w-14 h-14 rounded-xl object-cover border border-stone-200 shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-stone-900 text-sm leading-snug">{{ $product->name }}</p>
                            <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-[11px] text-stone-500 mt-0.5">
                            {{ $product->category->name ?? '-' }} • Terjual: {{ $product->sold_count }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.products.quick-stock', $product) }}" method="POST" class="grid grid-cols-12 gap-2 items-center pt-2 border-t border-stone-100">
                    @csrf @method('PATCH')
                    <div class="col-span-6 flex items-center gap-1">
                        <span class="text-[11px] text-stone-400">Rp</span>
                        <input type="number" name="price" value="{{ $product->price }}" min="0" step="1000"
                               class="w-full rounded-lg border border-stone-300 bg-stone-50 px-2 py-1.5 text-xs font-semibold text-stone-800">
                    </div>
                    <div class="col-span-3 flex items-center gap-1">
                        <span class="text-[10px] text-stone-400">Stk</span>
                        <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                               class="w-full rounded-lg border border-stone-300 px-1.5 py-1.5 text-xs text-center font-semibold {{ $product->stock <= 5 ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-stone-50' }}">
                    </div>
                    <button type="submit" class="col-span-3 py-1.5 rounded-lg bg-stone-900 text-white text-[11px] font-semibold">
                        Simpan
                    </button>
                </form>

                <div class="flex items-center gap-2 pt-1">
                    <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-cream-100 text-stone-900 border border-cream-300 text-xs font-semibold">Edit Foto & Detail</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Arsipkan produk ini dari katalog?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-8 text-center text-xs text-stone-400">Belum ada produk.</div>
        @endforelse
        <div class="pt-2">{{ $products->links() }}</div>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3.5">Produk Bouquet</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Edit Cepat Harga (Rp) & Stok</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi Lengkap</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $product->name }}</p>
                                        <p class="text-[11px] text-stone-500">
                                            Terjual: {{ $product->sold_count }}
                                            {{ $product->is_best_seller ? '• ⭐ Best Seller' : '' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-stone-600">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('admin.products.quick-stock', $product) }}" method="POST" class="inline-flex flex-wrap items-center gap-2">
                                    @csrf @method('PATCH')
                                    <div class="flex items-center gap-1">
                                        <span class="text-[11px] text-stone-400">Rp</span>
                                        <input type="number" name="price" value="{{ $product->price }}" min="0" step="1000"
                                               class="w-28 rounded-lg border border-stone-300 bg-stone-50 px-2 py-1 text-xs font-semibold text-stone-800">
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-[11px] text-stone-400">Stok</span>
                                        <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                               class="w-16 rounded-lg border border-stone-300 px-2 py-1 text-xs text-center font-semibold {{ $product->stock <= 5 ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-stone-50' }}">
                                    </div>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-stone-900 hover:bg-stone-700 text-white text-[11px] font-semibold">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-1.5 rounded-lg bg-cream-100 hover:bg-cream-200 text-stone-900 border border-cream-300 text-xs font-semibold">Edit Foto & Detail</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Arsipkan produk ini dari katalog?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-stone-400">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-stone-100">{{ $products->links() }}</div>
    </div>
</div>
@endsection
