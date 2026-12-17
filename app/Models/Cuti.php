<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cuti extends Model
{
    protected $table = 'tcuti';
    public $timestamps = false;

    protected $fillable = [
        'tahunnilai',
        'nokp',
        'kodcuti',
        'bilcuti',
        'catatan',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(KodCuti::class, 'kodcuti', 'kodcuti');
    }

    public function tahun(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'tahunnilai', 'id');
    }
}
