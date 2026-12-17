<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusPpsm extends Model
{
    protected $table = 'status_ppsm';
    public $timestamps = false;

    protected $fillable = [
        'tahunapc',
        'kodptj',
        'status_ppsm',
    ];

    public function tahun(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'tahunapc', 'id');
    }

    public function ptj(): BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kodptj', 'kodptj');
    }
}
