<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING_APPROVAL = 'PENDING_APPROVAL';
    case APPROVED = 'APPROVED';
    case ASSIGNED_TO_REP = 'ASSIGNED_TO_REP';
    case IN_TRANSIT = 'IN_TRANSIT';
    case DELIVERED = 'DELIVERED';
    case DELIVERY_ATTEMPT_FAILED = 'DELIVERY_ATTEMPT_FAILED';
    case SETTLED = 'SETTLED';
    case CANCELLED = 'CANCELLED';

    public function labelAr(): string
    {
        return match ($this) {
            self::PENDING_APPROVAL => 'بانتظار الاعتماد',
            self::APPROVED => 'معتمدة',
            self::ASSIGNED_TO_REP => 'مسندة لمندوب',
            self::IN_TRANSIT => 'قيد التوصيل',
            self::DELIVERED => 'تم التسليم',
            self::DELIVERY_ATTEMPT_FAILED => 'تعذر التسليم',
            self::SETTLED => 'مسوّاة مالياً',
            self::CANCELLED => 'ملغاة',
        };
    }

    /** @return list<self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDING_APPROVAL => [self::APPROVED, self::CANCELLED],
            self::APPROVED => [self::ASSIGNED_TO_REP, self::CANCELLED],
            self::ASSIGNED_TO_REP => [self::IN_TRANSIT, self::CANCELLED],
            self::IN_TRANSIT => [self::DELIVERED, self::DELIVERY_ATTEMPT_FAILED],
            self::DELIVERY_ATTEMPT_FAILED => [self::IN_TRANSIT, self::CANCELLED],
            self::DELIVERED => [self::SETTLED],
            self::SETTLED, self::CANCELLED => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }
}