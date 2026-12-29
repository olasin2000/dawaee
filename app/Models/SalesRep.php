<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SalesRep extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 'warehouse_id', 'national_id', 'vehicle_type', 'is_available', 'current_cash_custody',
    ];

    protected function casts(): array
    {
        return ['is_available' => 'boolean'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function geoZones()
    {
        return $this->belongsToMany(GeoZone::class, 'rep_zone_assignments', 'sales_rep_id', 'geo_zone_id');
    }
    public function orders() { return $this->hasMany(Order::class, 'assigned_rep_id'); }
    public function cashCustodies() { return $this->hasMany(RepCashCustody::class); }
}