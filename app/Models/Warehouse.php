<?php

namespace App\Models;

use App\Enums\CurrencyCode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'owner_user_id',
        'governorate_id',
        'name',
        'moh_license_no',
        'license_doc_url',
        'tax_reg_no',
        'min_order_amount',
        'default_currency',
    ];

    protected function casts(): array
    {
        return [
            'default_currency' => CurrencyCode::class,
        ];
    }

    public function owner() { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function governorate() { return $this->belongsTo(Governorate::class); }
    public function salesReps() { return $this->hasMany(SalesRep::class); }
    public function inventories() { return $this->hasMany(WarehouseInventory::class); }
    public function creditLimits() { return $this->hasMany(PharmacyCreditLimit::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function ledgerEntries() { return $this->hasMany(FinancialLedger::class); }
}
