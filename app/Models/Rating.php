<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'service_quality',
        'punctuality',
        'response_speed',
        'treatment',
        'overall',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'service_quality' => 'integer',
            'punctuality' => 'integer',
            'response_speed' => 'integer',
            'treatment' => 'integer',
            'overall' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
