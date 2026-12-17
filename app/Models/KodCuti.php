<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodCuti extends Model
{
    protected $table = 'tkodcuti';
    protected $primaryKey = 'kodcuti';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodcuti',
        'cuti',
    ];

    public function rekodCuti(): HasMany
    {
        return $this->hasMany(Cuti::class, 'kodcuti', 'kodcuti');
    }
}
