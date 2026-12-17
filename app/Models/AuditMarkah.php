<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditMarkah extends Model
{
    protected $table = 'atkeventlog';
    public $timestamps = false;

    protected $fillable = [
        'userid',
        'stamp',
        'node',
        'action',
        'primarykey',
        'nokp',
        'tahun',
        'prevmarkahp1',
        'currmarkahp1',
        'prevmarkahp2',
        'currmarkahp2',
        'prevcalon',
        'currcalon',
    ];

    protected $casts = [
        'stamp' => 'datetime',
        'tahun' => 'integer',
        'prevmarkahp1' => 'decimal:2',
        'currmarkahp1' => 'decimal:2',
        'prevmarkahp2' => 'decimal:2',
        'currmarkahp2' => 'decimal:2',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nokp', 'nokp');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userid', 'id');
    }
}
