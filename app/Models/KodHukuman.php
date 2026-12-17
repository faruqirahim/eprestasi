<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodHukuman extends Model
{
    protected $table = 'kod_hukuman';
    protected $primaryKey = 'kod_hukuman';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kod_hukuman',
        'hukuman',
    ];
}
