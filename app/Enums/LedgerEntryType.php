<?php

namespace App\Enums;

enum LedgerEntryType: string
{
    case INVOICE_DEBIT = 'INVOICE_DEBIT';
    case PAYMENT_CREDIT = 'PAYMENT_CREDIT';
    case RETURN_CREDIT = 'RETURN_CREDIT';

    public function labelAr(): string
    {
        return match ($this) {
            self::INVOICE_DEBIT => 'مديونية فاتورة',
            self::PAYMENT_CREDIT => 'دفعة مسددة',
            self::RETURN_CREDIT => 'إشعار مرتجع',
        };
    }
}