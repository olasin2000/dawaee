<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeoZone extends Model
{
    protected $fillable = ['governorate_id', 'name_ar', 'is_delivery_accessible'];

    protected function casts(): array
    {
        return ['is_delivery_accessible' => 'boolean'];
    }

    public function governorate() { return $this->belongsTo(Governorate::class); }
    public function pharmacies() { return $this->hasMany(Pharmacy::class); }
    public function salesReps()
    {
        return $this->belongsToMany(SalesRep::class, 'rep_zone_assignments', 'geo_zone_id', 'sales_rep_id');
    }
}