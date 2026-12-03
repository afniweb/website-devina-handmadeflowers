@extends('layouts.store')
@section('title', 'Daftar Akun — ' . ($storeName ?? 'Atelier Fleur'))

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl border border-cream-200 shadow-sm p-8">
        <div class="text-center mb-7">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-cream-200 bg-cream-50 shadow-sm mb-4">
                <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                     class="w-full h-full object-cover scale-125">
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso">Daftar Akun Baru</h1>
            <p class="text-sm text-taupe mt-1.5">Selamat datang di galeri bouquet Devina_Handmadeflowers</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Nomor WhatsApp Aktif</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-taupe mt-6">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="text-cream-700 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
