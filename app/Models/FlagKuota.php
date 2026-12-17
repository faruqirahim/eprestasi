<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlagKuota extends Model
{
    protected $table = 'tflagkuota';
    public $timestamps = false;

    protected $fillable = [
        'peratus',
        'tahun',
        'status',
    ];
}
