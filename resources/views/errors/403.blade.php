@extends('layouts.store')
@section('title', '403 Akses Ditolak')

@section('content')
<div class="max-w-lg mx-auto px-4 py-20 text-center">
    <div class="bg-white rounded-3xl border border-cream-200 p-10 shadow-sm">
        <span class="inline-block px-4 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-4">403 • Akses Dibatasi (RBAC)</span>
        <h1 class="font-serif text-3xl font-semibold text-espresso">Maaf, Akses Tidak Diizinkan</h1>
        <p class="text-sm text-taupe mt-3 leading-relaxed">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="px-6 py-2.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-xs font-semibold">Kembali ke Beranda</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 rounded-full bg-cream-100 border border-cream-300 text-espresso text-xs font-semibold">Ke Panel Admin</a>
                @elseif(auth()->user()->isOwner())
                    <a href="{{ route('owner.analytics') }}" class="px-6 py-2.5 rounded-full bg-cream-100 border border-cream-300 text-espresso text-xs font-semibold">Ke Panel Pengelola</a>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
