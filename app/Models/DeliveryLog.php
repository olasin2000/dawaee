<?php

namespace App\Models;

use App\Enums\DeliveryEventStatus;
use App\Enums\VerificationMethod;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DeliveryLog extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_id', 'sales_rep_id', 'event_status', 'verification_method',
        'signature_url', 'failure_reason', 'client_recorded_at', 'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'event_status' => DeliveryEventStatus::class,
            'verification_method' => VerificationMethod::class,
            'client_recorded_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }

    public function order() { return $this->belongsTo(Order::class); }
    public function salesRep() { return $this->belongsTo(SalesRep::class); }
}