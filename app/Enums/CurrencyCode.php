<?php

namespace App\Enums;

enum CurrencyCode: string
{
    case ILS = 'ILS';
    case USD = 'USD';
    case JOD = 'JOD';

    public function labelAr(): string
    {
        return match ($this) {
            self::ILS => 'شيكل',
            self::USD => 'دولار أمريكي',
            self::JOD => 'دينار أردني',
        };
    }
}