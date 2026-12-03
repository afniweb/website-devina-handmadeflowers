@extends('layouts.dashboard')
@section('title', 'Ulasan Pembeli')
@section('page_title', 'Ulasan Pembeli (Database)')
@section('page_subtitle', 'Seluruh ulasan yang ditulis pembeli di halaman utama otomatis masuk dan tersimpan di tabel customer_reviews.')

@section('content')
<div class="space-y-5">
    <!-- Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-500 font-medium">Total Ulasan Tersimpan</p>
                <p class="text-2xl font-bold text-stone-900 mt-1">{{ $totalReviews }}</p>
            </div>
            <span class="text-2xl">💬</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-500 font-medium">Rata-rata Rating Toko</p>
                <p class="text-2xl font-bold text-amber-500 mt-1">★ {{ number_format($avgRating, 1) }} <span class="text-sm font-normal text-stone-400">/ 5.0</span></p>
            </div>
            <span class="text-2xl">⭐</span>
        </div>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.store-reviews.index') }}" method="GET" class="bg-white rounded-2xl border border-stone-200 p-4 flex flex-col sm:flex-row gap-2.5 sm:items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama pembeli, kategori, atau isi ulasan..."
               class="w-full sm:flex-1 rounded-xl bg-stone-50 border border-stone-300 px-4 py-2 text-sm">
        <select name="rating" class="w-full sm:w-auto rounded-xl bg-stone-50 border border-stone-300 px-3 py-2 text-sm">
            <option value="">Semua Bintang</option>
            @foreach([5, 4, 3, 2, 1] as $star)
                <option value="{{ $star }}" {{ (string) request('rating') === (string) $star ? 'selected' : '' }}>{{ $star }} Bintang</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 sm:flex-none px-5 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold">Filter</button>
            @if(request('q') || request('rating'))
                <a href="{{ route('admin.store-reviews.index') }}" class="px-4 py-2 rounded-xl bg-stone-100 text-stone-600 text-xs font-semibold">Reset</a>
            @endif
        </div>
    </form>

    <!-- Reviews List -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm divide-y divide-stone-100 overflow-hidden">
        @forelse($reviews as $review)
            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4 hover:bg-stone-50/50">
                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0 {{ $review->avatar_color }}">
                        {{ $review->initial }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-semibold text-sm text-stone-900">{{ $review->reviewer_name }}</p>
                            @if($review->service_tag)
                                <span class="px-2.5 py-0.5 rounded-full bg-cream-100 text-cream-800 text-[11px] font-semibold">{{ $review->service_tag }}</span>
                            @endif
                            <span class="text-xs text-amber-500 font-semibold">{{ str_repeat('★', $review->rating) }}</span>
                        </div>
                        <p class="text-[11px] text-stone-400 mt-0.5">
                            {{ $review->created_at->format('d M Y, H:i') }} WIB • 👍 {{ $review->helpful_count }} bermanfaat
                        </p>
                        <p class="text-sm text-stone-700 mt-2 leading-relaxed whitespace-pre-line">{{ $review->comment }}</p>
                        @if($review->photo_url)
                            <a href="{{ $review->photo_url }}" target="_blank" class="inline-block mt-2.5">
                                <img src="{{ $review->photo_url }}" alt="Foto ulasan" class="w-20 h-20 rounded-xl object-cover border border-stone-200">
                            </a>
                        @endif
                    </div>
                </div>

                <form action="{{ route('admin.store-reviews.destroy', $review) }}" method="POST"
                      onsubmit="return confirm('Hapus ulasan ini secara permanen dari database?')" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="from" value="admin">
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                        Hapus
                    </button>
                </form>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-stone-400">
                Belum ada ulasan pembeli yang masuk ke database.
            </div>
        @endforelse

        @if($reviews->hasPages())
            <div class="p-4 border-t border-stone-100">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
