<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WateringLog extends Model
{
    protected $fillable = [
        'moisture_level',
        'is_watering',
    ];
}
