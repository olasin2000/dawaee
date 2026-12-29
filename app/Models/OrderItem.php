<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_id', 'batch_id', 'requested_qty', 'approved_qty',
        'bonus_qty', 'unit_price_snapshot', 'adjustment_reason',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function batch() { return $this->belongsTo(InventoryBatch::class, 'batch_id'); }
}