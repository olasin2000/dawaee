<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'owner_user_id', 'geo_zone_id', 'pharmacy_name', 'pharmacist_name',
        'syndicate_license_no', 'license_url', 'gps_lat', 'gps_lng', 'address_details',
    ];

    public function owner() { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function geoZone() { return $this->belongsTo(GeoZone::class); }
    public function creditLimits() { return $this->hasMany(PharmacyCreditLimit::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function ledgerEntries() { return $this->hasMany(FinancialLedger::class); }
}
