<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ARRANGING = 'arranging';
    public const STATUS_DELIVERING = 'delivering';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_code',
        'user_id',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_district',
        'shipping_city',
        'shipping_note',
        'shipping_method',
        'payment_method',
        'order_note',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'total_cost',
        'status',
        'whatsapp_sent_at',
        'is_archived',
    ];

    protected $casts = [
        'whatsapp_sent_at' => 'datetime',
        'is_archived' => 'boolean',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => [
                'label' => 'Menunggu Konfirmasi',
                'short' => 'Pending',
                'dot' => 'bg-amber-400',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                'emoji' => '🟡',
            ],
            self::STATUS_ARRANGING => [
                'label' => 'Sedang Dirangkai',
                'short' => 'Diproses',
                'dot' => 'bg-sky-400',
                'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
                'emoji' => '🔵',
            ],
            self::STATUS_DELIVERING => [
                'label' => 'Dalam Pengiriman',
                'short' => 'Dikirim',
                'dot' => 'bg-violet-400',
                'badge' => 'bg-violet-50 text-violet-800 border-violet-200',
                'emoji' => '🟣',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Selesai',
                'short' => 'Selesai',
                'dot' => 'bg-emerald-400',
                'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'emoji' => '🟢',
            ],
            self::STATUS_CANCELLED => [
                'label' => 'Dibatalkan',
                'short' => 'Dibatalkan',
                'dot' => 'bg-rose-400',
                'badge' => 'bg-rose-50 text-rose-800 border-rose-200',
                'emoji' => '🔴',
            ],
        ];
    }

    public static function shippingMethods(): array
    {
        return [
            'kurir_toko' => [
                'label' => 'Kurir Toko (Same Day / Terjadwal)',
                'cost' => (int) Setting::getValue('shipping_kurir_toko', 20000),
                'desc' => 'Diantar langsung oleh kurir florist agar rangkaian tetap sempurna.',
            ],
            'ambil_ditempat' => [
                'label' => 'Ambil di Tempat (Self Pick-Up)',
                'cost' => 0,
                'desc' => 'Ambil langsung di studio Atelier Fleur tanpa biaya kirim.',
            ],
            'ekspedisi' => [
                'label' => 'Ekspedisi Reguler (Khusus Dried/Snack/Money)',
                'cost' => (int) Setting::getValue('shipping_ekspedisi', 30000),
                'desc' => 'Dikemas menggunakan boks kardus pelindung khusus pengiriman luar kota.',
            ],
        ];
    }

    public static function paymentMethods(): array
    {
        return [
            'transfer_bank' => 'Transfer Bank (BCA / Mandiri)',
            'qris' => 'QRIS (Semua E-Wallet & Mobile Banking)',
            'cod' => 'Bayar di Tempat (COD / Tunai saat Pengambilan)',
        ];
    }

    public function getStatusMetaAttribute(): array
    {
        $map = self::statuses();
        return $map[$this->status] ?? $map[self::STATUS_PENDING];
    }

    public function getShippingMethodLabelAttribute(): string
    {
        return self::shippingMethods()[$this->shipping_method]['label'] ?? $this->shipping_method;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::paymentMethods()[$this->payment_method] ?? $this->payment_method;
    }

    public function getNetProfitAttribute(): int
    {
        return max(0, (int) $this->subtotal - (int) $this->total_cost);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function whatsappLogs()
    {
        return $this->hasMany(WhatsappLog::class)->latest();
    }
}
