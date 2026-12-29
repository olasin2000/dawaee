<?php

namespace App\Models;

use App\Enums\CurrencyCode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class WarehouseInventory extends Model
{
    use HasUuids;

    protected $table = 'warehouse_inventory';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'warehouse_id',
        'master_drug_id',
        'unit_price',
        'currency',
        'bonus_buy_qty',
        'bonus_free_qty',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'currency' => CurrencyCode::class,
            'is_active' => 'boolean',
        ];
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function drug()
    {
        return $this->belongsTo(MasterDrug::class, 'master_drug_id');
    }

    public function batches()
    {
        return $this->hasMany(InventoryBatch::class, 'inventory_id');
    }
}
