@extends('layouts.dashboard')
@section('title', 'Manajemen Staf & Peran')
@section('page_title', 'Manajemen Staf & Role Management')
@section('page_subtitle', 'Eksklusif Pengelola: buat akun staf, atur peran Admin/Pengelola, dan aktif/nonaktifkan akses.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Create New Staff -->
    <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 p-6 shadow-sm h-fit">
        <h2 class="font-bold text-stone-900 text-sm mb-4">Tambah Akun Staf Baru</h2>
        <form action="{{ route('owner.staff.store') }}" method="POST" class="space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Email Staf *</label>
                <input type="email" name="email" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" required placeholder="0812xxxxxxxx" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Peran (Role) *</label>
                <select name="role" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                    <option value="admin">Admin Operasional / CS</option>
                    <option value="owner">Pengelola (Owner)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi Awal *</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">
                Buat Akun Staf
            </button>
        </form>
    </div>

    <!-- Staff Table -->
    <div class="lg:col-span-8 space-y-4">
        @foreach($staffMembers as $member)
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm" x-data="{ edit: false }">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center font-bold text-sm {{ $member->isOwner() ? 'bg-stone-900 text-cream-300' : 'bg-cream-200 text-stone-800' }}">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-stone-900 text-sm">{{ $member->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $member->isOwner() ? 'bg-stone-900 text-cream-300' : 'bg-sky-100 text-sky-800' }}">
                                    {{ $member->role_label }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $member->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $member->email }} • {{ $member->phone ?: '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" @click="edit = !edit" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-semibold text-stone-800">Ubah Data</button>
                        @if((int) $member->id !== (int) auth()->id())
                            <form action="{{ route('owner.staff.toggle', $member) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $member->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                    {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <form x-show="edit" x-cloak action="{{ route('owner.staff.update', $member) }}" method="POST" class="mt-4 pt-4 border-t border-stone-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $member->name }}" required class="rounded-lg border border-stone-300 px-3 py-2" placeholder="Nama">
                    <input type="email" name="email" value="{{ $member->email }}" required class="rounded-lg border border-stone-300 px-3 py-2" placeholder="Email">
                    <input type="text" name="phone" value="{{ $member->phone }}" required class="rounded-lg border border-stone-300 px-3 py-2" placeholder="Nomor WA">
                    <select name="role" class="rounded-lg border border-stone-300 px-3 py-2">
                        <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>Admin Operasional</option>
                        <option value="owner" {{ $member->role === 'owner' ? 'selected' : '' }}>Pengelola (Owner)</option>
                    </select>
                    <input type="password" name="password" placeholder="Kata sandi baru (kosongkan jika tidak diubah)" class="sm:col-span-2 rounded-lg border border-stone-300 px-3 py-2">
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-stone-900 text-white font-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
