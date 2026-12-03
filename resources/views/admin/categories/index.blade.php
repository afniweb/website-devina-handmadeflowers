@extends('layouts.dashboard')
@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori Bouquet')
@section('page_subtitle', 'Atur kategori utama yang tampil pada katalog dan bagian Kategori Unggulan di beranda.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Create Form -->
    <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 p-6 shadow-sm h-fit">
        <h2 class="font-bold text-stone-800 text-sm mb-4">Tambah Kategori Baru</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Graduation Bouquet" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="0" min="0" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Foto Ikon Melingkar</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs">
            </div>
            <div class="space-y-2 text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" checked> <span>Tampilkan di Kategori Unggulan Beranda</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> <span>Status Aktif</span></label>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">Simpan Kategori</button>
        </form>
    </div>

    <!-- Category List -->
    <div class="lg:col-span-8 space-y-4">
        @foreach($categories as $cat)
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm" x-data="{ editing: false }">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $cat->image_url }}" class="w-14 h-14 rounded-full object-cover border-2 border-cream-200">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-stone-900 text-sm">{{ $cat->name }}</h3>
                                @if($cat->is_featured)
                                    <span class="px-2 py-0.5 rounded-full bg-cream-100 text-cream-700 text-[10px] font-bold">Unggulan</span>
                                @endif
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $cat->description }}</p>
                            <p class="text-[11px] text-stone-400 mt-1">{{ $cat->products_count }} produk • Urutan #{{ $cat->sort_order }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" @click="editing = !editing" class="px-3 py-1.5 rounded-lg bg-stone-100 text-xs font-semibold text-stone-700">Edit</button>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">Hapus</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak action="{{ route('admin.categories.update', $cat) }}" method="POST" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-stone-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $cat->name }}" required class="rounded-lg border border-stone-300 px-3 py-2">
                    <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="rounded-lg border border-stone-300 px-3 py-2">
                    <input type="text" name="description" value="{{ $cat->description }}" class="sm:col-span-2 rounded-lg border border-stone-300 px-3 py-2">
                    <input type="file" name="image" accept="image/*" class="sm:col-span-2">
                    <div class="sm:col-span-2 flex items-center justify-between">
                        <div class="flex gap-4">
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1" {{ $cat->is_featured ? 'checked' : '' }}> Unggulan</label>
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" {{ $cat->is_active ? 'checked' : '' }}> Aktif</label>
                        </div>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-stone-900 text-white font-semibold">Update</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
