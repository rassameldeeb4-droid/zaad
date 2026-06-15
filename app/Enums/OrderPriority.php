<?php

namespace App\Enums;

enum OrderPriority: string
{
    case Normal = 'normal';
    case Urgent = 'urgent';
    case Emergency = 'emergency';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'عادي',
            self::Urgent => 'عاجل',
            self::Emergency => 'طارئ',
        };
    }
}
