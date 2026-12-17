<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodStatusAduan extends Model
{
    protected $table = 'kod_status';
    protected $primaryKey = 'kod_status';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kod_status',
        'status',
    ];
}
