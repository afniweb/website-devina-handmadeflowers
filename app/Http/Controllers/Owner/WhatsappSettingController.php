<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\WhatsappLog;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsappSettingController extends Controller
{
    public function index(WhatsAppService $waService)
    {
        $defaults = WhatsAppService::defaultTemplates();
        $settings = [
            'store_name' => Setting::getValue('store_name', 'Devina_Handmadeflowers'),
            'store_tagline' => Setting::getValue('store_tagline', 'Butik Bouquet Elegan'),
            'store_address' => Setting::getValue('store_address', ''),
            'store_maps_url' => Setting::getValue('store_maps_url', ''),
            'store_instagram_url' => Setting::getValue('store_instagram_url', ''),
            'store_facebook_name' => Setting::getValue('store_facebook_name', ''),
            'store_hours' => Setting::getValue('store_hours', ''),
            'store_email' => Setting::getValue('store_email', ''),
            'store_bank_info' => Setting::getValue('store_bank_info', ''),
            'shipping_kurir_toko' => Setting::getValue('shipping_kurir_toko', 20000),
            'shipping_ekspedisi' => Setting::getValue('shipping_ekspedisi', 30000),
            'wa_provider' => Setting::getValue('wa_provider', 'simulation'),
            'wa_endpoint_url' => Setting::getValue('wa_endpoint_url', 'https://api.fonnte.com/send'),
            'wa_api_key' => Setting::getValue('wa_api_key', ''),
            'wa_api_token' => Setting::getValue('wa_api_token', ''),
            'wa_store_phone' => Setting::getValue('wa_store_phone', '6281224249843'),
            'wa_template_checkout' => Setting::getValue('wa_template_checkout', $defaults['wa_template_checkout']),
            'wa_template_arranging' => Setting::getValue('wa_template_arranging', $defaults['wa_template_arranging']),
            'wa_template_delivering' => Setting::getValue('wa_template_delivering', $defaults['wa_template_delivering']),
            'wa_template_completed' => Setting::getValue('wa_template_completed', $defaults['wa_template_completed']),
            'wa_template_cancelled' => Setting::getValue('wa_template_cancelled', $defaults['wa_template_cancelled']),
        ];

        $logs = WhatsappLog::with('order')->latest()->paginate(10);
        $connectionStatus = $waService->getConnectionStatus();

        return view('owner.whatsapp-settings', compact('settings', 'logs', 'connectionStatus'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'store_tagline' => ['nullable', 'string', 'max:200'],
            'store_address' => ['nullable', 'string', 'max:350'],
            'store_maps_url' => ['nullable', 'string', 'max:350'],
            'store_instagram_url' => ['nullable', 'string', 'max:350'],
            'store_facebook_name' => ['nullable', 'string', 'max:150'],
            'store_hours' => ['nullable', 'string', 'max:120'],
            'store_email' => ['nullable', 'email', 'max:150'],
            'store_bank_info' => ['nullable', 'string', 'max:300'],
            'shipping_kurir_toko' => ['required', 'integer', 'min:0'],
            'shipping_ekspedisi' => ['required', 'integer', 'min:0'],
            'wa_provider' => ['required', 'in:simulation,fonnte,wablas,meta_cloud,custom'],
            'wa_endpoint_url' => ['nullable', 'string', 'max:255'],
            'wa_api_key' => ['nullable', 'string', 'max:255'],
            'wa_api_token' => ['nullable', 'string', 'max:500'],
            'wa_store_phone' => ['required', 'string', 'max:30'],
            'wa_template_checkout' => ['required', 'string'],
            'wa_template_arranging' => ['required', 'string'],
            'wa_template_delivering' => ['required', 'string'],
            'wa_template_completed' => ['required', 'string'],
            'wa_template_cancelled' => ['required', 'string'],
        ]);

        foreach ($data as $key => $val) {
            $group = str_starts_with($key, 'wa_') ? 'whatsapp' : (str_starts_with($key, 'shipping_') ? 'shipping' : 'store');
            Setting::setValue($key, (string) ($val ?? ''), $group);
        }

        return back()->with('success', 'Konfigurasi Toko, WhatsApp API Gateway, dan Template Pesan berhasil disimpan.');
    }

    public function testConnection(Request $request, WhatsAppService $waService)
    {
        $data = $request->validate([
            'test_phone' => ['required', 'string', 'max:30'],
            'test_message' => ['nullable', 'string', 'max:500'],
        ]);

        $log = $waService->sendTestMessage($data['test_phone'], $data['test_message'] ?? null);

        if ($log->status === 'failed') {
            return back()->with('error', 'Uji pengiriman gagal: ' . $log->response_body);
        }

        return back()->with('success', 'Pesan uji WhatsApp berhasil diproses (' . strtoupper($log->status) . ') ke nomor ' . $log->phone . '.');
    }
}
