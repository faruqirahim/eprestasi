<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AduanTatatertib extends Model
{
    protected $table = 'aduan';
    public $timestamps = false;

    protected $fillable = [
        'nama_aduan',
        'ic_aduan',
        'no_fail_aduan',
        'tkh_salah',
        'kod_kesalahan',
        'kod_akta',
        'tkh_tindak_ptj',
        'kod_ptj',
        'kod_gred_aduan',
        'kod_status',
        'lain2status',
        'kod_hukuman',
        'tkh_hukuman',
        'nama_pengadu',
        'ic_pengadu',
        'alamat',
    ];

    protected $casts = [
        'tkh_salah' => 'date',
        'tkh_tindak_ptj' => 'date',
        'tkh_hukuman' => 'date',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'ic_aduan', 'nokp');
    }

    public function ptj(): BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kod_ptj', 'kodptj');
    }

    public function kesalahan(): BelongsTo
    {
        return $this->belongsTo(KodKesalahan::class, 'kod_kesalahan', 'kod_kesalahan');
    }

    public function akta(): BelongsTo
    {
        return $this->belongsTo(KodAkta::class, 'kod_akta', 'kod_akta');
    }

    public function statusAduan(): BelongsTo
    {
        return $this->belongsTo(KodStatusAduan::class, 'kod_status', 'kod_status');
    }

    public function hukuman(): BelongsTo
    {
        return $this->belongsTo(KodHukuman::class, 'kod_hukuman', 'kod_hukuman');
    }
}
