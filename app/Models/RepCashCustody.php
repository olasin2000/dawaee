<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class RepCashCustody extends Model
{
    use HasUuids;

    protected $table = 'rep_cash_custody';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'sales_rep_id', 'order_id', 'collected_amount', 'currency',
        'settlement_status', 'settled_by_user_id', 'settled_at',
    ];

    protected function casts(): array
    {
        return ['settled_at' => 'datetime'];
    }

    public function salesRep() { return $this->belongsTo(SalesRep::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function settledBy() { return $this->belongsTo(User::class, 'settled_by_user_id'); }
}