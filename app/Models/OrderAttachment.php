<?php

namespace App\Models;

use App\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Model;

class OrderAttachment extends Model
{
    protected $fillable = [
        'order_id',
        'file_path',
        'file_name',
        'file_type',
    ];

    protected function casts(): array
    {
        return [
            'file_type' => AttachmentType::class,
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
