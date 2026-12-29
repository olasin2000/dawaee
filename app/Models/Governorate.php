<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    protected $fillable = ['code', 'name_ar', 'name_en'];

    public function geoZones() { return $this->hasMany(GeoZone::class); }
    public function warehouses() { return $this->hasMany(Warehouse::class); }
}