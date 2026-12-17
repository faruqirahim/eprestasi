<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodBahagian extends Model
{
    protected $table = 'tkodbahagian';
    public $timestamps = false;

    protected $fillable = [
        'bahagian',
        'kodptj',
    ];

    public function ptj(): BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kodptj', 'kodptj');
    }

    public function units(): HasMany
    {
        return $this->hasMany(KodUnit::class, 'kodbahagian', 'id');
    }
}
