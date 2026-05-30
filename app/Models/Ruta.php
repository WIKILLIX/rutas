<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $fillable = [
        'origin_address',
        'origin_latitude',
        'origin_longitude',
        'destination_address',
        'destination_latitude',
        'destination_longitude',
        'total_distance_meters',
        'total_distance_text',
        'total_duration_seconds',
        'total_duration_text',
        'overview_polyline',
    ];

    public function tramos()
    {
        return $this->hasMany(Tramo::class)->orderBy('sort_order');
    }
}
