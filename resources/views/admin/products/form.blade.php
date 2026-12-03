@extends('layouts.dashboard')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk Baru')
@section('page_title', $product->exists ? 'Edit Produk Bouquet' : 'Tambah Produk Bouquet Baru')
@section('page_subtitle', 'Atur foto utama, galeri, harga, dan stok — pelanggan dapat menuliskan request wrapping langsung di halaman produk.')

@section('content')
<div class="max-w-4xl"
     x-data="{
        previewUrl: @js($product->exists && $product->image ? $product->image_url : null),
        handleMainImage(e) {
            const file = e.target.files[0];
            if (file) this.previewUrl = URL.createObjectURL(file);
        }
     }">

    <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900 mb-4 inline-block">← Kembali ke Daftar Produk</a>

    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <!-- Informasi Dasar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Produk Bouquet *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Kategori *</label>
                <select name="category_id" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Stok Fisik *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 10) }}" min="0" required
                       class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Harga Jual (Rp) — Isi 0 / kosongkan jika tanpa harga</label>
                <input type="number" name="price" value="{{ old('price', $product->exists ? $product->price : 0) }}" min="0"
                       class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">
            </div>

            @if(auth()->user()->isOwner())
                <div>
                    <label class="block text-xs font-semibold text-cream-700 mb-1.5">Harga Modal / HPP (Rp) — Khusus Owner</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? 85000) }}" min="0"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                </div>
            @endif
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Ringkasan Singkat (Tampil di Kartu Katalog)</label>
            <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}"
                   class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Deskripsi Lengkap *</label>
            <textarea name="description" rows="4" required
                      class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Upload & Live Preview Foto -->
        <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-5">
            <h3 class="font-bold text-stone-800 text-sm">Foto Utama & Galeri Pendukung</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Foto Utama Produk</label>
                    <template x-if="previewUrl">
                        <img :src="previewUrl" class="w-32 h-32 rounded-2xl object-cover border border-stone-300 mb-3 shadow-sm">
                    </template>
                    <input type="file" name="image" accept="image/*" @change="handleMainImage"
                           class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-stone-900 file:text-white file:font-semibold">
                    <p class="text-[11px] text-stone-400 mt-1">Format JPG/PNG/WEBP, maks 5 MB.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Tambah Foto Galeri Pendukung</label>
                    <input type="file" name="gallery_images[]" accept="image/*" multiple
                           class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-cream-600 file:text-white file:font-semibold">
                    <p class="text-[11px] text-stone-400 mt-1">Bisa pilih beberapa foto sekaligus.</p>

                    @if($product->exists && is_array($product->gallery) && count($product->gallery) > 0)
                        <p class="text-[11px] font-semibold text-stone-600 mt-3 mb-2">Foto Galeri Saat Ini (centang untuk hapus):</p>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product->gallery as $gPath)
                                <label class="relative group cursor-pointer">
                                    <img src="{{ \App\Models\Product::resolveImageUrl($gPath) }}" class="w-16 h-16 rounded-xl object-cover border border-stone-300">
                                    <input type="checkbox" name="remove_gallery[]" value="{{ $gPath }}" class="absolute top-1 right-1 rounded text-rose-600">
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-1">
            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded text-cream-600">
                <span>Tandai sebagai Produk Terlaris (Best Seller)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->exists ? $product->is_active : true) ? 'checked' : '' }} class="rounded text-cream-600">
                <span>Tampilkan di Etalase Katalog</span>
            </label>
        </div>

        <div class="pt-4 border-t border-stone-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold">
                {{ $product->exists ? 'Simpan Perubahan ke Database' : 'Simpan Produk Baru ke Database' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
