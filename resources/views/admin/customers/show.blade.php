@extends('layouts.dashboard')
@section('title', 'Detail Pelanggan — ' . $customer->name)
@section('page_title', 'Profil Pelanggan & Riwayat Pesanan')
@section('page_subtitle', 'Mode baca terbatas untuk verifikasi layanan Customer Service.')

@section('content')
<div class="space-y-6">
    <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">← Kembali ke Data Pelanggan</a>

    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-xs text-stone-500">Nama Lengkap</p>
            <p class="font-bold text-stone-900">{{ $customer->name }}</p>
            <p class="text-xs text-stone-500 mt-1">{{ $customer->email }}</p>
        </div>
        <div>
            <p class="text-xs text-stone-500">Nomor WhatsApp</p>
            <p class="font-mono font-semibold text-stone-800">{{ $customer->phone ?: '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-stone-500">Alamat Utama</p>
            <p class="text-xs text-stone-700">{{ $customer->address ? "{$customer->address}, {$customer->district}, {$customer->city}" : 'Belum dilengkapi' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 font-bold text-sm text-stone-800">Riwayat Pesanan Pelanggan</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-5 py-3.5 font-mono font-bold">{{ $order->order_code }}</td>
                            <td class="px-4 py-3.5 text-xs text-stone-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3.5 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $order->status_meta['badge'] }}">
                                    {{ $order->status_meta['emoji'] }} {{ $order->status_meta['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-cream-700 hover:underline">Detail →</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-stone-400">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
