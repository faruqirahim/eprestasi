<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sandangan extends Model
{
    protected $table = 'tsandangan';
    public $timestamps = false;

    protected $fillable = [
        'tahunnilai',
        'nokp',
        'idunit',
        'tkhmskunit',
        'kodbahagian',
        'kodptj',
        'idjawatan',
        'kodgred',
        'gred',
        'kodstjawatan',
        'tkhmskjab',
        'tkhkeluarjab',
        'st_pinjam',
        'st_pangku',
        'ptjasal',
        'kategori',
        'flag_bersara',
        'tkhlantikannow',
        'tkhsahlantikannow',
        'tkh_tatatertib',
        'kodsakit',
    ];

    protected $casts = [
        'tkhmskunit' => 'date',
        'tkhmskjab' => 'date',
        'tkhkeluarjab' => 'date',
        'tkhlantikannow' => 'date',
        'tkhsahlantikannow' => 'date',
        'tkh_tatatertib' => 'date',
        'gred' => 'integer',
        'flag_bersara' => 'integer',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function jawatan(): BelongsTo
    {
        return $this->belongsTo(KodJawatan::class, 'idjawatan', 'idjawatan');
    }

    public function ptj(): BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kodptj', 'kodptj');
    }

    public function bahagian(): BelongsTo
    {
        return $this->belongsTo(KodBahagian::class, 'kodbahagian', 'id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(KodUnit::class, 'idunit', 'id');
    }

    public function tahun(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'tahunnilai', 'id');
    }

    public function getGredLengkapAttribute(): string
    {
        return trim(($this->kodgred ?? '') . ($this->gred ? $this->gred : ''));
    }

    public function isMemangku(): bool
    {
        return strtoupper($this->st_pangku ?? '') === 'Y';
    }

    public function isPinjaman(): bool
    {
        return strtoupper($this->st_pinjam ?? '') === 'Y';
    }
}
