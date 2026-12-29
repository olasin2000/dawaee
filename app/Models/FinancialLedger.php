<?php

namespace App\Models;

use App\Enums\CurrencyCode;
use App\Enums\LedgerEntryType;
use App\Enums\PaymentMode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class FinancialLedger extends Model
{
    use HasUuids;

    protected $table = 'financial_ledger';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'warehouse_id',
        'pharmacy_id',
        'order_id',
        'entry_type',
        'amount',
        'currency',
        'payment_method',
        'running_balance',
    ];

    protected function casts(): array
    {
        return [
            'entry_type' => LedgerEntryType::class,
            'currency' => CurrencyCode::class,
            'payment_method' => PaymentMode::class,
        ];
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
