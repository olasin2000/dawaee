<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class MasterDrug extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'barcode', 'scientific_name', 'trade_name', 'dosage_form', 'strength', 'manufacturer', 'is_controlled_substance',
    ];

    protected function casts(): array
    {
        return ['is_controlled_substance' => 'boolean'];
    }

    public function warehouseInventories() { return $this->hasMany(WarehouseInventory::class, 'master_drug_id'); }
}