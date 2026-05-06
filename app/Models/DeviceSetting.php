<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceSetting extends Model
{
    use HasFactory;

    // Izinkan Laravel mengisi kolom-kolom ini
    protected $fillable = [
        'mode',
        'pump_status',
        'moisture_threshold',
    ];
}
