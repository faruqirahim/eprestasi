<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodJawatan extends Model
{
    protected $table = 'tkodjawatan';
    protected $primaryKey = 'idjawatan';
    public $timestamps = false;

    protected $fillable = [
        'kodjawatan',
        'jawatan',
    ];
}
