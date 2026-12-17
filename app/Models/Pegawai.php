<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
    protected $table = 'tpegawai';
    protected $primaryKey = 'nokp';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nokp',
        'nama',
        'kodgelaran',
        'jantina',
        'bangsa',
        'agama',
        'kodstjawatan',
        'kodptj',
        'kodbahagian',
        'idunit',
        'kategori',
        'kodtatatertib',
        'tkhlahir',
        'tkhlantikan',
        'tkhlantikannow',
        'tkhsahjawatannow',
        'tkhmskjab',
        'tkhkeluarjab',
        'tkhsahjawatan',
        'tkhsahlantikan',
        'tkhmpencen',
        'tkhtapisan',
        'flag_bersara',
        'kodsakit',
        'umurbersara',
    ];

    protected function casts(): array
    {
        return [
            'tkhlahir' => 'date',
            'tkhlantikan' => 'date',
            'tkhlantikannow' => 'date',
            'tkhsahjawatannow' => 'date',
            'tkhmskjab' => 'date',
            'tkhkeluarjab' => 'date',
            'tkhsahjawatan' => 'date',
            'tkhsahlantikan' => 'date',
            'tkhmpencen' => 'date',
            'tkhtapisan' => 'date',
        ];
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

    public function harta(): HasMany
    {
        return $this->hasMany(HartaPegawai::class, 'nokp', 'nokp');
    }

    public function hartaTerkini(): HasOne
    {
        return $this->hasOne(HartaPegawai::class, 'nokp', 'nokp')->latestOfMany('tkhiharta');
    }

    public function tatatertib(): HasMany
    {
        return $this->hasMany(AduanTatatertib::class, 'ic_aduan', 'nokp');
    }

    public function sandangan(): HasMany
    {
        return $this->hasMany(Sandangan::class, 'nokp', 'nokp');
    }

    public function sandanganTerkini(): HasOne
    {
        return $this->hasOne(Sandangan::class, 'nokp', 'nokp')->latestOfMany('id');
    }

    public function catatanApc(): HasMany
    {
        return $this->hasMany(CatatApc::class, 'nokp', 'nokp');
    }

    public function markah(): HasMany
    {
        return $this->hasMany(Markah::class, 'nokp', 'nokp');
    }

    public function cuti(): HasMany
    {
        return $this->hasMany(Cuti::class, 'nokp', 'nokp');
    }
}
