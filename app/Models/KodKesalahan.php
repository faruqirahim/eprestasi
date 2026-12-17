<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodKesalahan extends Model
{
    protected $table = 'kod_kesalahan';
    protected $primaryKey = 'kod_kesalahan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kod_kesalahan',
        'kesalahan',
    ];
}
