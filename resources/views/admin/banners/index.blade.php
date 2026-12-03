@extends('layouts.dashboard')
@section('title', 'Banner Promosi Beranda')
@section('page_title', 'Kelola Banner Promosi Beranda')
@section('page_subtitle', 'Tambah atau edit gambar, judul hero, subjudul, dan tombol CTA beranda — otomatis tersimpan di database.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-6 shadow-sm h-fit">
        <h2 class="font-bold text-stone-800 text-sm mb-4">Tambah Banner Promosi Baru</h2>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Teks Badge</label>
                <input type="text" name="badge_text" placeholder="Koleksi Wisuda 2026" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Judul Utama Banner *</label>
                <input type="text" name="title" required placeholder="Special Edition Graduation Bouquet" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Subjudul</label>
                <textarea name="subtitle" rows="2" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Teks Tombol CTA *</label>
                    <input type="text" name="cta_text" value="Pesan Sekarang" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">URL Tujuan *</label>
                    <input type="text" name="cta_url" value="/katalog" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Gambar Banner</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs">
            </div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked> <span>Aktifkan Banner</span></label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-stone-900 text-white text-xs font-semibold">Simpan Banner ke Database</button>
        </form>
    </div>

    <div class="lg:col-span-7 space-y-4">
        @foreach($banners as $banner)
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm" x-data="{ editing: false }">
                <img src="{{ $banner->image_url }}" class="w-full h-48 object-cover">
                <div class="p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $banner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                                {{ $banner->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                            <h3 class="font-bold text-stone-900 mt-1.5">{{ $banner->title }}</h3>
                            <p class="text-xs text-stone-500 mt-1">{{ $banner->subtitle }}</p>
                            <p class="text-[11px] text-cream-700 font-semibold mt-2">CTA: "{{ $banner->cta_text }}" → {{ $banner->cta_url }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" @click="editing = !editing" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold">Edit</button>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <!-- Inline Edit Banner Form -->
                    <form x-show="editing" x-cloak action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data"
                          class="mt-4 pt-4 border-t border-stone-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @csrf @method('PUT')
                        <input type="text" name="badge_text" value="{{ $banner->badge_text }}" placeholder="Badge" class="rounded-lg border border-stone-300 px-3 py-2">
                        <input type="number" name="sort_order" value="{{ $banner->sort_order }}" placeholder="Urutan" class="rounded-lg border border-stone-300 px-3 py-2">
                        <input type="text" name="title" value="{{ $banner->title }}" required placeholder="Judul Banner" class="sm:col-span-2 rounded-lg border border-stone-300 px-3 py-2 font-semibold">
                        <textarea name="subtitle" rows="2" placeholder="Subjudul" class="sm:col-span-2 rounded-lg border border-stone-300 px-3 py-2">{{ $banner->subtitle }}</textarea>
                        <input type="text" name="cta_text" value="{{ $banner->cta_text }}" required placeholder="Teks CTA" class="rounded-lg border border-stone-300 px-3 py-2">
                        <input type="text" name="cta_url" value="{{ $banner->cta_url }}" required placeholder="URL CTA" class="rounded-lg border border-stone-300 px-3 py-2">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Ganti Gambar Banner (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-xs">
                        </div>
                        <div class="sm:col-span-2 flex items-center justify-between">
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}> Aktifkan Banner</label>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-stone-900 text-white font-semibold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
