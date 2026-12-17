<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodAkta extends Model
{
    protected $table = 'kod_akta';
    protected $primaryKey = 'kod_akta';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kod_akta',
        'akta',
    ];
}
