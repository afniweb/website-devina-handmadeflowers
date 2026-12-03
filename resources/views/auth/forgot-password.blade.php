@extends('layouts.store')
@section('title', 'Lupa Kata Sandi — Devina_Handmadeflowers')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-cream-200 shadow-sm p-7 sm:p-9">
        <div class="text-center mb-6">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-cream-200 bg-cream-50 shadow-sm mb-4">
                <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                     class="w-full h-full object-cover scale-125">
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso">Lupa Kata Sandi</h1>
            <p class="text-xs sm:text-sm text-taupe mt-2 leading-relaxed">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan kode verifikasi 6 digit ke email Anda untuk mengatur ulang kata sandi.
            </p>
        </div>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold shadow-sm transition">
                Kirim Kode Verifikasi ke Email
            </button>
        </form>
    </div>
</div>
@endsection
