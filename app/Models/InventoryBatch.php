<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InventoryBatch extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'inventory_id', 'batch_number', 'expiry_date', 'available_qty', 'reserved_qty', 'near_expiry_alert_sent',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'near_expiry_alert_sent' => 'boolean',
        ];
    }

    public function inventory() { return $this->belongsTo(WarehouseInventory::class, 'inventory_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class, 'batch_id'); }
}
