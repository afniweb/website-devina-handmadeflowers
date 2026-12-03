@extends('layouts.dashboard')
@section('title', 'Pengaturan WhatsApp API & Toko')
@section('page_title', 'Pengaturan WhatsApp API Gateway & Info Toko')
@section('page_subtitle', 'Eksklusif Pengelola: konfigurasi endpoint, token API, nomor pusat, template pesan otomatis, dan uji koneksi.')

@section('content')
<div class="space-y-6">
    <!-- Connection Status + Quick Test -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-5">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs font-bold {{ $connectionStatus['badge_class'] }}">
                <span class="w-2.5 h-2.5 rounded-full {{ $connectionStatus['dot_class'] }}"></span>
                <span>{{ $connectionStatus['label'] }}</span>
            </span>
            <h2 class="font-bold text-stone-900 text-base mt-3">Uji Pengiriman Pesan WhatsApp API</h2>
            <p class="text-xs text-stone-500 mt-1">Gunakan Mode Simulasi untuk pengujian lokal tanpa biaya, atau hubungkan Fonnte / Wablas / Meta Cloud API.</p>
        </div>

        <form action="{{ route('owner.whatsapp.test') }}" method="POST" class="lg:col-span-7 flex flex-wrap gap-2.5">
            @csrf
            <input type="text" name="test_phone" value="{{ $settings['wa_store_phone'] }}" required placeholder="Nomor tujuan (628xxx)"
                   class="flex-1 min-w-[180px] rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-xs">
            <input type="text" name="test_message" placeholder="Pesan tes kustom (opsional)"
                   class="flex-1 min-w-[200px] rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-xs">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                Kirim Pesan Tes
            </button>
        </form>
    </div>

    <!-- Main Configuration Form -->
    <form action="{{ route('owner.whatsapp.update') }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- WhatsApp API Gateway Config -->
            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
                <h3 class="font-bold text-stone-900 text-sm border-b border-stone-100 pb-3">1. Kredensial WhatsApp API Gateway</h3>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Provider Gateway</label>
                    <select name="wa_provider" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2.5 text-sm">
                        <option value="simulation" {{ $settings['wa_provider'] === 'simulation' ? 'selected' : '' }}>Mode Simulasi / Log Lokal (Tanpa Token Berbayar)</option>
                        <option value="fonnte" {{ $settings['wa_provider'] === 'fonnte' ? 'selected' : '' }}>Fonnte API</option>
                        <option value="wablas" {{ $settings['wa_provider'] === 'wablas' ? 'selected' : '' }}>Wablas API</option>
                        <option value="meta_cloud" {{ $settings['wa_provider'] === 'meta_cloud' ? 'selected' : '' }}>Meta WhatsApp Cloud API</option>
                        <option value="custom" {{ $settings['wa_provider'] === 'custom' ? 'selected' : '' }}>Custom REST Webhook</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Endpoint URL</label>
                    <input type="text" name="wa_endpoint_url" value="{{ $settings['wa_endpoint_url'] }}" placeholder="https://api.fonnte.com/send"
                           class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">API Key (Opsional)</label>
                        <input type="text" name="wa_api_key" value="{{ $settings['wa_api_key'] }}"
                               class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">API Token / Authorization</label>
                        <input type="password" name="wa_api_token" value="{{ $settings['wa_api_token'] }}"
                               class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor WhatsApp Pusat Toko (Direct Chat)</label>
                    <input type="text" name="wa_store_phone" value="{{ $settings['wa_store_phone'] }}" required placeholder="6281234567890"
                           class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm font-mono">
                </div>
            </div>

            <!-- Store General Info & Shipping Rates -->
            <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
                <h3 class="font-bold text-stone-900 text-sm border-b border-stone-100 pb-3">2. Informasi Umum Toko & Ongkos Kirim</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Toko *</label>
                        <input type="text" name="store_name" value="{{ $settings['store_name'] }}" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Email Toko</label>
                        <input type="email" name="store_email" value="{{ $settings['store_email'] }}" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Tagline Toko</label>
                    <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] }}" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat & Jam Operasional</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="store_address" value="{{ $settings['store_address'] }}" placeholder="Alamat Studio" class="rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                        <input type="text" name="store_hours" value="{{ $settings['store_hours'] }}" placeholder="Jam Buka" class="rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Link Google Maps, Instagram & Facebook</label>
                    <div class="space-y-2">
                        <input type="text" name="store_maps_url" value="{{ $settings['store_maps_url'] }}" placeholder="URL Google Maps" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="store_instagram_url" value="{{ $settings['store_instagram_url'] }}" placeholder="URL Instagram" class="rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                            <input type="text" name="store_facebook_name" value="{{ $settings['store_facebook_name'] }}" placeholder="Nama Facebook" class="rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Info Rekening Transfer Bank</label>
                    <input type="text" name="store_bank_info" value="{{ $settings['store_bank_info'] }}" class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Ongkir Kurir Toko (Rp)</label>
                        <input type="number" name="shipping_kurir_toko" value="{{ $settings['shipping_kurir_toko'] }}" min="0" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Ongkir Ekspedisi (Rp)</label>
                        <input type="number" name="shipping_ekspedisi" value="{{ $settings['shipping_ekspedisi'] }}" min="0" required class="w-full rounded-xl bg-stone-50 border border-stone-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Message Templates -->
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="font-bold text-stone-900 text-sm">3. Template Pesan Otomatis WhatsApp</h3>
                <p class="text-xs text-stone-500 mt-1">
                    Variabel tersedia: <code class="bg-stone-100 px-1 rounded">{nama_pelanggan}</code>, <code class="bg-stone-100 px-1 rounded">{kode_pesanan}</code>, <code class="bg-stone-100 px-1 rounded">{daftar_item}</code>, <code class="bg-stone-100 px-1 rounded">{total}</code>, <code class="bg-stone-100 px-1 rounded">{status}</code>, <code class="bg-stone-100 px-1 rounded">{alamat}</code>, <code class="bg-stone-100 px-1 rounded">{catatan_admin}</code>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="md:col-span-2">
                    <label class="block font-semibold text-stone-700 mb-1">Template Tagihan & Konfirmasi Checkout</label>
                    <textarea name="wa_template_checkout" rows="5" required class="w-full rounded-xl bg-stone-50 border border-stone-300 p-3 font-mono text-xs">{{ $settings['wa_template_checkout'] }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">🔵 Template Status: Sedang Dirangkai</label>
                    <textarea name="wa_template_arranging" rows="3" required class="w-full rounded-xl bg-stone-50 border border-stone-300 p-3 font-mono text-xs">{{ $settings['wa_template_arranging'] }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">🟣 Template Status: Dalam Pengiriman</label>
                    <textarea name="wa_template_delivering" rows="3" required class="w-full rounded-xl bg-stone-50 border border-stone-300 p-3 font-mono text-xs">{{ $settings['wa_template_delivering'] }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">🟢 Template Status: Selesai</label>
                    <textarea name="wa_template_completed" rows="3" required class="w-full rounded-xl bg-stone-50 border border-stone-300 p-3 font-mono text-xs">{{ $settings['wa_template_completed'] }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">🔴 Template Status: Dibatalkan</label>
                    <textarea name="wa_template_cancelled" rows="3" required class="w-full rounded-xl bg-stone-50 border border-stone-300 p-3 font-mono text-xs">{{ $settings['wa_template_cancelled'] }}</textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-stone-100 flex justify-end">
                <button type="submit" class="px-7 py-3 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold">
                    Simpan Semua Pengaturan
                </button>
            </div>
        </div>
    </form>

    <!-- WhatsApp API Delivery Logs -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 font-bold text-sm text-stone-900">Riwayat Log Pengiriman WhatsApp API</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-4 py-3">Tujuan & Event</th>
                        <th class="px-4 py-3">Isi Pesan</th>
                        <th class="px-4 py-3">Provider</th>
                        <th class="px-4 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-5 py-3 whitespace-nowrap text-stone-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <p class="font-mono font-semibold text-stone-800">{{ $log->phone }}</p>
                                <p class="text-[10px] uppercase text-stone-500">{{ $log->event_type }}</p>
                            </td>
                            <td class="px-4 py-3 max-w-md"><p class="line-clamp-2 text-stone-700 whitespace-pre-line">{{ $log->message }}</p></td>
                            <td class="px-4 py-3 text-stone-500">{{ $log->provider }}</td>
                            <td class="px-4 py-3 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $log->status === 'failed' ? 'bg-rose-100 text-rose-700' : ($log->status === 'sent' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800') }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-stone-400">Belum ada log pengiriman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-stone-100">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
