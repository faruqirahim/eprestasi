<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahunApcTarikh extends Model
{
    protected $table = 'ttahunapc_om_tarikh';
    public $timestamps = false;

    protected $fillable = [
        'ttahunapc_id',
        'tkhsidang',
        'tkhsurat',
        'rujukanfail',
        'bilsurat',
        'tkhapc',
        'tkhraptai',
        'tempatapc',
        'rujsuratjemputan',
        'persidangan',
        'kodptj',
    ];

    protected $casts = [
        'tkhsidang' => 'date',
        'tkhsurat' => 'date',
        'tkhapc' => 'date',
        'tkhraptai' => 'date',
        'persidangan' => 'integer',
        'ttahunapc_id' => 'integer',
    ];

    public function tahunApc(): BelongsTo
    {
        return $this->belongsTo(TahunApc::class, 'ttahunapc_id', 'id');
    }

    public function ptj(): BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kodptj', 'kodptj');
    }
}
