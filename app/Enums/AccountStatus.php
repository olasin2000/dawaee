<?php

namespace App\Enums;

enum AccountStatus: string
{
    case PENDING_VERIFICATION = 'PENDING_VERIFICATION';
    case ACTIVE = 'ACTIVE';
    case SUSPENDED = 'SUSPENDED';
    case REJECTED = 'REJECTED';

    public function labelAr(): string
    {
        return match ($this) {
            self::PENDING_VERIFICATION => 'بانتظار التحقق',
            self::ACTIVE => 'نشط',
            self::SUSPENDED => 'موقوف',
            self::REJECTED => 'مرفوض',
        };
    }
}