<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'scan_num',
        'pysical_activity',
        'nutrition',
        'enviroment',
        'psychological_wellbeing',
        'sleeping_regime',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
