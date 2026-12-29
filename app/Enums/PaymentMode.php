<?php

namespace App\Enums;

enum PaymentMode: string
{
    case CASH_COD = 'CASH_COD';
    case CREDIT = 'CREDIT';
    case BANK_TRANSFER = 'BANK_TRANSFER';
    case JAWWAL_PAY = 'JAWWAL_PAY';
    case PALPAY = 'PALPAY';

    public function labelAr(): string
    {
        return match ($this) {
            self::CASH_COD => 'نقدي عند الاستلام',
            self::CREDIT => 'ذمة آجلة',
            self::BANK_TRANSFER => 'تحويل بنكي',
            self::JAWWAL_PAY => 'جوال باي',
            self::PALPAY => 'بال باي',
        };
    }
}