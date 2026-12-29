<?php

namespace App\Models;

use App\Enums\CurrencyCode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PharmacyCreditLimit extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'warehouse_id', 'pharmacy_id', 'credit_limit', 'current_debt', 'currency', 'is_credit_active',
    ];

    protected function casts(): array
    {
        return [
            'currency' => CurrencyCode::class,
            'is_credit_active' => 'boolean',
        ];
    }

    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function pharmacy() { return $this->belongsTo(Pharmacy::class); }
}