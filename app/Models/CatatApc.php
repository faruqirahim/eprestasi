<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatApc extends Model
{
    protected $table = 'tcatatapc';
    public $timestamps = false;

    protected $fillable = [
        'tmarkah_id',
        'tahunnilai',
        'nokp',
        'asas',
    ];

    public function markah(): BelongsTo
    {
        return $this->belongsTo(Markah::class, 'tmarkah_id', 'id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function tahun(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'tahunnilai', 'id');
    }
}
