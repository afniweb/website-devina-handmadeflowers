@extends('layouts.dashboard')
@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Daftar akun pelanggan terdaftar (akses baca untuk layanan Customer Service & verifikasi pesanan).')

@section('content')
<div class="space-y-5">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="bg-white rounded-2xl border border-stone-200 p-4 flex gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor WhatsApp pelanggan..."
               class="flex-1 rounded-xl bg-stone-50 border border-stone-300 px-4 py-2 text-sm">
        <button type="submit" class="px-5 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold">Cari</button>
    </form>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama Pelanggan</th>
                        <th class="px-4 py-3.5">Kontak WhatsApp</th>
                        <th class="px-4 py-3.5">Kota / Alamat</th>
                        <th class="px-4 py-3.5 text-center">Jumlah Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($customers as $cust)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-stone-900">{{ $cust->name }}</p>
                                <p class="text-xs text-stone-500">{{ $cust->email }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-stone-700">{{ $cust->phone ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-stone-600">{{ $cust->city ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-center font-bold text-stone-800">{{ $cust->orders_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.customers.show', $cust) }}" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-semibold text-stone-800">Lihat Riwayat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-stone-400">Belum ada pelanggan terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-stone-100">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
