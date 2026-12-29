<?php

namespace App\Enums;

enum VerificationMethod: string
{
    case OTP_4_DIGIT = 'OTP_4_DIGIT';
    case QR_SIGNATURE = 'QR_SIGNATURE';
    case NONE = 'NONE';
}