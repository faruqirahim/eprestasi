<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Markah extends Model
{
    protected $table = 'tmarkah';
    public $timestamps = false;

    protected $fillable = [
        'tsandangan_id',
        'tsandangan_history_id',
        'tahunnilai',
        'nokp',
        'markahp1',
        'markahp2',
        'purata',
        'catatan',
        'thntrmapc',
        'thnapcprev',
        'calonapc',
        'persidangan',
        'calonkhas',
        'flag',
    ];

    protected function casts(): array
    {
        return [
            'markahp1' => 'decimal:2',
            'markahp2' => 'decimal:2',
            'purata' => 'decimal:2',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function tahun(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'tahunnilai', 'id');
    }

    public function catatanApc(): HasMany
    {
        return $this->hasMany(CatatApc::class, 'tmarkah_id', 'id');
    }

    public function sandangan(): BelongsTo
    {
        return $this->belongsTo(Sandangan::class, 'tsandangan_id', 'id');
    }
}
