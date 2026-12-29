<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'SUPER_ADMIN';
    case WAREHOUSE_ADMIN = 'WAREHOUSE_ADMIN';
    case PHARMACY_USER = 'PHARMACY_USER';
    case SALES_REP = 'SALES_REP';

    public function labelAr(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدير النظام العام',
            self::WAREHOUSE_ADMIN => 'مدير المستودع',
            self::PHARMACY_USER => 'صيدلية فرعية',
            self::SALES_REP => 'مندوب مبيعات وتوصيل',
        };
    }
}