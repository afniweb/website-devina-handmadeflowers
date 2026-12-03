@extends('layouts.store')
@section('title', 'Keranjang Belanja — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Ringkasan Pilihan</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso mt-1">Keranjang Belanja</h1>
    </div>

    @if($items->isEmpty())
        <div class="bg-white rounded-3xl border border-cream-200 p-14 text-center shadow-sm">
            <div class="w-16 h-16 rounded-full bg-cream-100 mx-auto flex items-center justify-center text-2xl mb-4">🛍️</div>
            <h2 class="font-serif text-2xl text-espresso font-semibold">Keranjang Anda masih kosong</h2>
            <p class="text-sm text-taupe mt-2 mb-6">Temukan bouquet bernuansa lembut krem & putih untuk momen istimewa Anda.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-7 py-3 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold transition">
                Jelajahi Katalog Bouquet
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Cart Items (Responsive: Mobile Cards + Desktop Table) -->
            <div class="lg:col-span-8 space-y-4">
                <!-- Mobile Card List -->
                <div class="md:hidden space-y-3">
                    @foreach($items as $item)
                        <div class="bg-white rounded-2xl border border-cream-200 p-4 shadow-sm space-y-3">
                            <div class="flex items-start gap-3">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}"
                                     class="w-20 h-20 rounded-xl object-cover border border-cream-200 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('catalog.show', $item->product->slug) }}" class="font-serif font-semibold text-sm text-espresso leading-snug block">
                                        {{ $item->product->name }}
                                    </a>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-cream-100 text-[11px] text-espresso">Wrapping: {{ $item->ribbon_color }}</span>
                                    @if($item->greeting_card_note)
                                        <p class="text-[11px] text-taupe mt-1 italic">Kartu: "{{ $item->greeting_card_note }}"</p>
                                    @endif
                                    <p class="text-sm font-bold text-cream-700 mt-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between pt-2.5 border-t border-cream-100">
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                        <button type="submit" {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                                class="w-8 h-8 rounded-full bg-cream-50 border border-cream-300 text-espresso font-bold disabled:opacity-40">−</button>
                                    </form>
                                    <span class="w-8 text-center font-semibold text-sm">{{ $item->quantity }}</span>
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                        <button type="submit" class="w-8 h-8 rounded-full bg-cream-50 border border-cream-300 text-espresso font-bold">+</button>
                                    </form>
                                </div>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-semibold">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block bg-white rounded-3xl border border-cream-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-cream-100/80 border-b border-cream-200 text-xs uppercase tracking-wider text-taupe">
                                <tr>
                                    <th class="px-5 py-4">Produk Bouquet</th>
                                    <th class="px-4 py-4">Harga Satuan</th>
                                    <th class="px-4 py-4 text-center">Kuantitas</th>
                                    <th class="px-4 py-4 text-right">Subtotal</th>
                                    <th class="px-4 py-4 text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-cream-100">
                                @foreach($items as $item)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <div class="flex items-start gap-4">
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}"
                                                     class="w-16 h-16 rounded-xl object-cover border border-cream-200 shrink-0">
                                                <div>
                                                    <a href="{{ route('catalog.show', $item->product->slug) }}" class="font-serif font-semibold text-espresso hover:text-cream-700">
                                                        {{ $item->product->name }}
                                                    </a>
                                                    <div class="flex flex-wrap gap-1.5 mt-1.5">
                                                        <span class="px-2.5 py-0.5 rounded-full bg-cream-100 text-[11px] text-espresso">Request Wrapping: {{ $item->ribbon_color }}</span>
                                                    </div>
                                                    @if($item->greeting_card_note)
                                                        <p class="text-[11px] text-taupe mt-1.5 italic">Kartu: "{{ $item->greeting_card_note }}"</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap font-medium text-espresso">
                                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                                    <button type="submit" {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                                            class="w-7 h-7 rounded-full bg-cream-50 border border-cream-300 text-espresso font-bold hover:bg-cream-200 disabled:opacity-40">−</button>
                                                </form>
                                                <span class="w-8 text-center font-semibold">{{ $item->quantity }}</span>
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                                    <button type="submit"
                                                            class="w-7 h-7 rounded-full bg-cream-50 border border-cream-300 text-espresso font-bold hover:bg-cream-200">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-right font-bold text-cream-700 whitespace-nowrap">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl border border-cream-200 p-6 shadow-sm sticky top-24 space-y-5">
                    <h2 class="font-serif text-xl font-semibold text-espresso">Ringkasan Belanja</h2>
                    <div class="space-y-2.5 text-sm border-y border-cream-200 py-4">
                        <div class="flex justify-between text-taupe">
                            <span>Total Item</span>
                            <span class="font-semibold text-espresso">{{ $items->sum('quantity') }} bouquet</span>
                        </div>
                        <div class="flex justify-between text-taupe">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-espresso">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-taupe">Biaya pengiriman dihitung pada halaman checkout sesuai metode kirim pilihan Anda.</p>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}"
                           class="block w-full text-center py-3.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                            Lanjut ke Checkout →
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full text-center py-3.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                            Masuk untuk Melanjutkan Checkout →
                        </a>
                        <p class="text-[11px] text-center text-taupe">Keranjang Anda akan tersimpan otomatis saat masuk atau mendaftar.</p>
                    @endauth

                    <a href="{{ route('catalog.index') }}" class="block text-center text-xs font-semibold text-cream-700 hover:underline">
                        ← Tambah Bouquet Lainnya
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
