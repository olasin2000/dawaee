<?php

namespace App\Enums;

enum DeliveryEventStatus: string
{
    case PICKED_UP = 'PICKED_UP';
    case IN_TRANSIT = 'IN_TRANSIT';
    case DELIVERED = 'DELIVERED';
    case FAILED_ATTEMPT = 'FAILED_ATTEMPT';

    public function labelAr(): string
    {
        return match ($this) {
            self::PICKED_UP => 'استلام من المستودع',
            self::IN_TRANSIT => 'في الطريق',
            self::DELIVERED => 'تم التسليم',
            self::FAILED_ATTEMPT => 'تعذر الوصول',
        };
    }
}