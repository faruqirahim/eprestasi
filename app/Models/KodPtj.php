<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodPtj extends Model
{
    protected $table = 'tkodptj';
    protected $primaryKey = 'kodptj';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodptj',
        'ptj',
        'ketuaptj',
        'alamat',
        'BilStaff',
        'nokp_ketuaptj',
        'email',
    ];

    public function bahagian(): HasMany
    {
        return $this->hasMany(KodBahagian::class, 'kodptj', 'kodptj');
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'kodptj', 'kodptj');
    }
}
