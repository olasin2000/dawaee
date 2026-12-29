<?php

namespace App\Enums;

enum CustodySettlementStatus: string
{
    case HELD_BY_REP = 'HELD_BY_REP';
    case SETTLED_WITH_WAREHOUSE = 'SETTLED_WITH_WAREHOUSE';

    public function labelAr(): string
    {
        return match ($this) {
            self::HELD_BY_REP => 'في عهدة المندوب',
            self::SETTLED_WITH_WAREHOUSE => 'مورّدة للمستودع',
        };
    }
}