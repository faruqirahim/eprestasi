<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KodUnit extends Model
{
    protected $table = 'tkodunit';
    public $timestamps = false;

    protected $fillable = [
        'kodbahagian',
        'unit',
    ];

    public function bahagian(): BelongsTo
    {
        return $this->belongsTo(KodBahagian::class, 'kodbahagian', 'id');
    }
}
