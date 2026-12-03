<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'phone',
        'event_type',
        'message',
        'provider',
        'status',
        'response_body',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
