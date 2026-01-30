<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dob',
        'dot',
        'scan_number',
        'physical_activity',
        'nutrition',
        'enviroment',
        'psychological_wellbeing',
        'sleeping_regime',
    ];
}
