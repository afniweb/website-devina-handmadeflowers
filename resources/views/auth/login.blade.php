@extends('layouts.store')
@section('title', 'Masuk — Devina_Handmadeflowers')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12"
     x-data="{ tab: @js($errors->has('name') || $errors->has('phone') || old('form_mode') === 'register' ? 'register' : 'login') }">
    <div class="bg-white rounded-3xl border border-cream-200 shadow-sm p-7 sm:p-9">
        <!-- Logo & Clean Welcome Title -->
        <div class="text-center mb-6">
            <div class="w-28 h-28 mx-auto rounded-full overflow-hidden border-2 border-cream-200 bg-cream-50 shadow-sm mb-4">
                <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                     class="w-full h-full object-cover scale-125">
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso leading-snug">
                Selamat datang di galeri bouquet Devina_Handmadeflowers
            </h1>
        </div>

        <!-- Tab Switcher -->
        <div class="grid grid-cols-2 p-1 rounded-2xl bg-cream-100 border border-cream-200 mb-6 text-xs font-semibold">
            <button type="button" @click="tab = 'login'"
                    :class="tab === 'login' ? 'bg-white text-espresso shadow-sm' : 'text-taupe hover:text-espresso'"
                    class="py-2.5 rounded-xl transition">
                Masuk (Login)
            </button>
            <button type="button" @click="tab = 'register'"
                    :class="tab === 'register' ? 'bg-white text-espresso shadow-sm' : 'text-taupe hover:text-espresso'"
                    class="py-2.5 rounded-xl transition">
                Daftar Akun Baru
            </button>
        </div>

        <!-- LOGIN FORM -->
        <form x-show="tab === 'login'" action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="form_mode" value="login">
            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-espresso">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-cream-700 hover:underline font-medium">Lupa kata sandi?</a>
                </div>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-taupe">
                    <input type="checkbox" name="remember" class="rounded border-cream-300 text-cream-600">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('staff.login') }}" class="text-cream-700 hover:underline font-medium">Portal Staf →</a>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                Masuk Sekarang
            </button>
        </form>

        <!-- REGISTER FORM -->
        <form x-show="tab === 'register'" x-cloak action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="form_mode" value="register">
            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                    @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">No. WhatsApp Aktif *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                    @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Alamat Pengiriman (Opsional)</label>
                <input type="text" name="address" value="{{ old('address') }}" placeholder="Jl. Contoh No. 10, Kecamatan, Kota"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Kata Sandi *</label>
                    <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                    @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-espresso mb-1.5">Konfirmasi Sandi *</label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi sandi"
                           class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-espresso hover:bg-cream-800 text-white text-sm font-semibold shadow-sm transition">
                Daftar & Masuk
            </button>
        </form>
    </div>
</div>
@endsection
