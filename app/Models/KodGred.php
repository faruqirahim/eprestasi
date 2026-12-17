<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodGred extends Model
{
    protected $table = 'tkodgred';
    protected $primaryKey = 'kodgred';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodgred',
        'gred',
        'kodkategori',
    ];
}
