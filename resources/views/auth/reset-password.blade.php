@extends('layouts.store')
@section('title', 'Verifikasi & Reset Kata Sandi — Devina_Handmadeflowers')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-cream-200 shadow-sm p-7 sm:p-9">
        <div class="text-center mb-6">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-cream-200 bg-cream-50 shadow-sm mb-4">
                <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                     class="w-full h-full object-cover scale-125">
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso">Verifikasi Email & Atur Sandi Baru</h1>
            <p class="text-xs sm:text-sm text-taupe mt-2">
                Masukkan kode verifikasi 6 digit yang dikirim ke email terdaftar Anda, lalu buat kata sandi baru.
            </p>
        </div>

        @if(session('local_mail_preview'))
            @php $mailPrev = session('local_mail_preview'); @endphp
            <div class="mb-5 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                <p class="font-bold">Mode Uji Lokal (Email Log Aktif)</p>
                <p>Server SMTP belum dikonfigurasi di <code>.env</code>, sehingga email verifikasi untuk <strong>{{ $mailPrev['email'] }}</strong> dicatat secara lokal.</p>
                <p class="pt-1">Kode Verifikasi 6 Digit: <span class="inline-block font-mono font-bold text-base tracking-widest bg-white px-2.5 py-0.5 rounded-lg border border-amber-300 text-espresso">{{ $mailPrev['code'] }}</span></p>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required placeholder="nama@email.com"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Kode Verifikasi Email (6 Angka)</label>
                <input type="text" name="code" value="{{ old('code', $code) }}" required maxlength="6" inputmode="numeric" placeholder="Contoh: 482910"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-center font-mono text-lg tracking-[0.4em] font-bold focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('code') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Kata Sandi Baru</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-espresso mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi baru"
                       class="w-full rounded-xl bg-cream-50 border border-cream-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-espresso hover:bg-cream-800 text-white text-sm font-semibold shadow-sm transition">
                Verifikasi & Simpan Kata Sandi Baru
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-cream-200 text-center space-y-2 text-xs">
            <a href="{{ route('password.request') }}" class="text-cream-700 font-semibold hover:underline block">Kirim Ulang Kode Verifikasi</a>
            <a href="{{ route('login') }}" class="text-taupe hover:text-espresso block">← Kembali ke Halaman Masuk</a>
        </div>
    </div>
</div>
@endsection
