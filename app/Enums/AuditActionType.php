<?php

namespace App\Enums;

enum AuditActionType: string
{
    case INSERT = 'INSERT';
    case UPDATE = 'UPDATE';
    case DELETE = 'DELETE';
    case STATUS_CHANGE = 'STATUS_CHANGE';
    case SETTLEMENT = 'SETTLEMENT';
}