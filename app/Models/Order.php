<?php

namespace App\Models;

use App\Enums\CurrencyCode;
use App\Enums\OrderStatus;
use App\Enums\PaymentMode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_number',
        'checkout_group_id',
        'pharmacy_id',
        'warehouse_id',
        'assigned_rep_id',
        'status',
        'payment_mode',
        'total_amount',
        'currency',
        'delivery_otp_hash',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_mode' => PaymentMode::class,
            'currency' => CurrencyCode::class,
        ];
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function assignedRep()
    {
        return $this->belongsTo(SalesRep::class, 'assigned_rep_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryLogs()
    {
        return $this->hasMany(DeliveryLog::class);
    }

    public function cashCustodies()
    {
        return $this->hasMany(RepCashCustody::class);
    }
}
