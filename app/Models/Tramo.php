<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tramo extends Model
{
    protected $fillable = [
        'ruta_id',
        'sort_order',
        'origin_city',
        'destination_city',
        'distance_meters',
        'distance_text',
        'duration_seconds',
        'duration_text',
        'polyline',
    ];

    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }
}
