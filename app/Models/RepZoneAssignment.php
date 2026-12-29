<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class RepZoneAssignment extends Pivot
{
    protected $table = 'rep_zone_assignments';

    protected $fillable = [
        'sales_rep_id',
        'geo_zone_id',
    ];
}