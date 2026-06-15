<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppConfig extends Model
{
    protected $table = 'whatsapp_configs';

    protected $fillable = [
        'api_key',
        'api_url',
        'phone_number_id',
        'admin_phone',
        'is_active',
        'otp_api_key',
        'otp_api_url',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
