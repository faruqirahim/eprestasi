<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HartaPegawai extends Model
{
    protected $table = 'tpegawai_om_harta';
    public $timestamps = false;

    protected $fillable = [
        'nokp',
        'tkhiharta',
    ];

    protected $casts = [
        'tkhiharta' => 'date',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function isSahLaku(): bool
    {
        if (!$this->tkhiharta) {
            return false;
        }

        return Carbon::parse($this->tkhiharta)->addYears(5)->isFuture();
    }

    public function getTarikhLuputAttribute(): ?Carbon
    {
        return $this->tkhiharta ? Carbon::parse($this->tkhiharta)->addYears(5) : null;
    }
}
