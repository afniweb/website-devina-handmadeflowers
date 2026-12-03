@extends('layouts.store')
@section('title', 'Profil & Alamat — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-cream-600">Akun Saya</span>
            <h1 class="font-serif text-3xl font-semibold text-espresso mt-1">Profil & Alamat Pengiriman</h1>
        </div>
        <a href="{{ route('account.orders') }}" class="px-5 py-2.5 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300 text-xs font-semibold text-espresso transition">
            Lihat Riwayat Pesanan ({{ $recentOrdersCount }}) →
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-cream-200 p-7 shadow-sm">
            <h2 class="font-serif text-xl font-semibold text-espresso mb-5">Informasi Pribadi & Alamat Utama</h2>
            <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full rounded-xl bg-stone-100 border border-cream-200 px-4 py-2.5 text-sm text-taupe">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Alamat Pengiriman</label>
                    <textarea name="address" rows="2" class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Kecamatan</label>
                        <input type="text" name="district" value="{{ old('district', $user->district) }}"
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-espresso mb-1.5">Kota / Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $user->city) }}"
                               class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Patokan Alamat</label>
                    <input type="text" name="address_note" value="{{ old('address_note', $user->address_note) }}"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl border border-cream-200 p-7 shadow-sm h-fit">
            <h2 class="font-serif text-xl font-semibold text-espresso mb-5">Ubah Kata Sandi</h2>
            <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    @error('current_password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Kata Sandi Baru</label>
                    <input type="password" name="password" required class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                    @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm">
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-espresso hover:bg-cream-800 text-white text-sm font-semibold transition">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
