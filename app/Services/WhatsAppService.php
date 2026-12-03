<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public function getProvider(): string
    {
        return (string) Setting::getValue('wa_provider', 'simulation');
    }

    public function getStorePhone(): string
    {
        return $this->normalizePhone((string) Setting::getValue('wa_store_phone', '6281224249843'));
    }

    public function getConnectionStatus(): array
    {
        $provider = $this->getProvider();
        $endpoint = (string) Setting::getValue('wa_endpoint_url', '');
        $token = (string) Setting::getValue('wa_api_token', '');

        if ($provider === 'simulation') {
            return [
                'connected' => true,
                'mode' => 'simulation',
                'label' => 'WA API: Mode Simulasi Aktif',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot_class' => 'bg-amber-400',
            ];
        }

        if ($endpoint !== '' && $token !== '') {
            return [
                'connected' => true,
                'mode' => $provider,
                'label' => 'WA API: Terhubung (' . strtoupper($provider) . ')',
                'badge_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot_class' => 'bg-emerald-500',
            ];
        }

        return [
            'connected' => false,
            'mode' => $provider,
            'label' => 'WA API: Belum Dikonfigurasi',
            'badge_class' => 'bg-rose-50 text-rose-800 border-rose-200',
            'dot_class' => 'bg-rose-500',
        ];
    }

    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62') && strlen($digits) >= 9) {
            $digits = '62' . $digits;
        }
        return $digits ?: '6281234567890';
    }

    public function buildDirectChatUrl(?string $message = null, ?string $phone = null): string
    {
        $target = $this->normalizePhone($phone ?: $this->getStorePhone());
        $text = $message ?: 'Halo ' . Setting::getValue('store_name', 'Devina_Handmadeflowers') . ', saya ingin berkonsultasi dan memesan bouquet.';
        return 'https://wa.me/' . $target . '?text=' . rawurlencode($text);
    }

    public function formatOrderItemsText(Order $order): string
    {
        $order->loadMissing('items');
        $lines = [];
        foreach ($order->items as $idx => $item) {
            $no = $idx + 1;
            $line = "{$no}. {$item->product_name} (Wrapping: {$item->ribbon_color}) x{$item->quantity} = Rp " . number_format((int) $item->subtotal, 0, ',', '.');
            if ($item->greeting_card_note) {
                $line .= "\n   Kartu Ucapan: \"{$item->greeting_card_note}\"";
            }
            $lines[] = $line;
        }
        return implode("\n", $lines);
    }

    public function renderTemplate(string $templateKey, Order $order, ?string $customNote = null): string
    {
        $defaults = self::defaultTemplates();
        $template = (string) Setting::getValue($templateKey, $defaults[$templateKey] ?? '');

        $replacements = [
            '{nama_toko}' => (string) Setting::getValue('store_name', 'Atelier Fleur'),
            '{nama_pelanggan}' => $order->recipient_name,
            '{kode_pesanan}' => $order->order_code,
            '{tanggal}' => $order->created_at ? $order->created_at->format('d M Y H:i') : now()->format('d M Y H:i'),
            '{daftar_item}' => $this->formatOrderItemsText($order),
            '{subtotal}' => 'Rp ' . number_format((int) $order->subtotal, 0, ',', '.'),
            '{ongkir}' => 'Rp ' . number_format((int) $order->shipping_cost, 0, ',', '.'),
            '{total}' => 'Rp ' . number_format((int) $order->total_amount, 0, ',', '.'),
            '{metode_pengiriman}' => $order->shipping_method_label,
            '{metode_pembayaran}' => $order->payment_method_label,
            '{alamat}' => trim("{$order->shipping_address}, Kec. {$order->shipping_district}, {$order->shipping_city}"),
            '{status}' => $order->status_meta['label'] ?? ucfirst($order->status),
            '{catatan_admin}' => $customNote ? "\nCatatan Florist: {$customNote}" : '',
        ];

        return strtr($template, $replacements);
    }

    public function sendCheckoutInvoice(Order $order): WhatsappLog
    {
        $message = $this->renderTemplate('wa_template_checkout', $order);
        $log = $this->sendMessage($order->recipient_phone, $message, 'checkout', $order->id);

        if (in_array($log->status, ['sent', 'simulated'], true)) {
            $order->forceFill(['whatsapp_sent_at' => now()])->save();
        }

        return $log;
    }

    public function sendOrderStatusUpdate(Order $order, ?string $note = null): WhatsappLog
    {
        $templateMap = [
            Order::STATUS_PENDING => 'wa_template_checkout',
            Order::STATUS_ARRANGING => 'wa_template_arranging',
            Order::STATUS_DELIVERING => 'wa_template_delivering',
            Order::STATUS_COMPLETED => 'wa_template_completed',
            Order::STATUS_CANCELLED => 'wa_template_cancelled',
        ];

        $templateKey = $templateMap[$order->status] ?? 'wa_template_arranging';
        $message = $this->renderTemplate($templateKey, $order, $note);

        return $this->sendMessage($order->recipient_phone, $message, 'status_' . $order->status, $order->id);
    }

    public function sendTestMessage(string $phone, ?string $customMessage = null): WhatsappLog
    {
        $storeName = Setting::getValue('store_name', 'Atelier Fleur');
        $message = $customMessage ?: "Halo! Ini adalah pesan uji koneksi WhatsApp API dari *{$storeName}*.\nWaktu: " . now()->format('d M Y H:i:s') . "\nStatus: Koneksi berhasil.";
        return $this->sendMessage($phone, $message, 'test', null);
    }

    public function sendMessage(string $phone, string $message, string $eventType = 'general', ?int $orderId = null): WhatsappLog
    {
        $normalizedPhone = $this->normalizePhone($phone);
        $provider = $this->getProvider();
        $endpoint = trim((string) Setting::getValue('wa_endpoint_url', ''));
        $token = trim((string) Setting::getValue('wa_api_token', ''));
        $apiKey = trim((string) Setting::getValue('wa_api_key', ''));

        if ($provider === 'simulation' || $endpoint === '' || $token === '') {
            return WhatsappLog::create([
                'order_id' => $orderId,
                'phone' => $normalizedPhone,
                'event_type' => $eventType,
                'message' => $message,
                'provider' => $provider === 'simulation' ? 'simulation' : $provider . ' (fallback-simulasi)',
                'status' => 'simulated',
                'response_body' => json_encode([
                    'ok' => true,
                    'mode' => 'simulation',
                    'note' => 'Pesan direkam lokal untuk pengujian karena gateway berada pada Mode Simulasi atau kredensial belum diisi.',
                ]),
            ]);
        }

        try {
            $response = match ($provider) {
                'fonnte' => Http::timeout(12)
                    ->withHeaders(['Authorization' => $token])
                    ->asForm()
                    ->post($endpoint, [
                        'target' => $normalizedPhone,
                        'message' => $message,
                        'countryCode' => '62',
                    ]),

                'wablas' => Http::timeout(12)
                    ->withHeaders(['Authorization' => $token])
                    ->post($endpoint, [
                        'phone' => $normalizedPhone,
                        'message' => $message,
                    ]),

                'meta_cloud' => Http::timeout(12)
                    ->withToken($token)
                    ->post($endpoint, [
                        'messaging_product' => 'whatsapp',
                        'to' => $normalizedPhone,
                        'type' => 'text',
                        'text' => ['body' => $message],
                    ]),

                default => Http::timeout(12)
                    ->withHeaders(array_filter([
                        'Authorization' => 'Bearer ' . $token,
                        'X-API-Key' => $apiKey ?: null,
                        'Accept' => 'application/json',
                    ]))
                    ->post($endpoint, [
                        'phone' => $normalizedPhone,
                        'message' => $message,
                        'event' => $eventType,
                        'order_id' => $orderId,
                    ]),
            };

            return WhatsappLog::create([
                'order_id' => $orderId,
                'phone' => $normalizedPhone,
                'event_type' => $eventType,
                'message' => $message,
                'provider' => $provider,
                'status' => $response->successful() ? 'sent' : 'failed',
                'response_body' => mb_substr($response->body(), 0, 2000),
            ]);
        } catch (\Throwable $e) {
            return WhatsappLog::create([
                'order_id' => $orderId,
                'phone' => $normalizedPhone,
                'event_type' => $eventType,
                'message' => $message,
                'provider' => $provider,
                'status' => 'failed',
                'response_body' => $e->getMessage(),
            ]);
        }
    }

    public static function defaultTemplates(): array
    {
        return [
            'wa_template_checkout' => "Halo *{nama_pelanggan}*,\nTerima kasih telah memesan di *{nama_toko}*.\n\n*Rincian Tagihan Pesanan*\nKode Pesanan: *{kode_pesanan}*\nTanggal: {tanggal}\n\n{daftar_item}\n\nSubtotal: {subtotal}\nBiaya Kirim ({metode_pengiriman}): {ongkir}\n*Total Pembayaran: {total}*\nMetode Pembayaran: {metode_pembayaran}\nAlamat: {alamat}\n\nStatus saat ini: *{status}*\nSilakan lakukan pembayaran sesuai metode pilihan Anda dan balas pesan ini jika ada permintaan tambahan.",
            'wa_template_arranging' => "Halo *{nama_pelanggan}*,\nKabar baik! Pesanan bouquet Anda *{kode_pesanan}* telah kami konfirmasi dan kini *Sedang Dirangkai* oleh tim florist *{nama_toko}*.{catatan_admin}\n\nKami akan segera mengabarkan kembali saat bouquet siap dikirim.",
            'wa_template_delivering' => "Halo *{nama_pelanggan}*,\nBouquet cantik Anda pada pesanan *{kode_pesanan}* sudah selesai dirangkai dan kini *Dalam Pengiriman* menuju:\n{alamat}\n\nMetode: {metode_pengiriman}{catatan_admin}\nMohon pastikan nomor penerima aktif ya.",
            'wa_template_completed' => "Halo *{nama_pelanggan}*,\nPesanan *{kode_pesanan}* telah berstatus *Selesai*. Terima kasih telah mempercayakan momen spesial Anda kepada *{nama_toko}*!{catatan_admin}\n\nJangan lupa tinggalkan ulasan di halaman akun Anda.",
            'wa_template_cancelled' => "Halo *{nama_pelanggan}*,\nPesanan *{kode_pesanan}* di *{nama_toko}* telah *Dibatalkan*.{catatan_admin}\n\nJika ini di luar dugaan atau Anda ingin memesan ulang, silakan balas pesan WhatsApp ini.",
        ];
    }
}
