<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunApc extends Model
{
    protected $table = 'ttahunapc';
    public $timestamps = false;

    protected $fillable = [
        'tahunnilai',
        'tahunapc',
    ];

    public function markah(): HasMany
    {
        return $this->hasMany(Markah::class, 'tahunnilai', 'id');
    }

    public function tarikhPersidangan(): HasMany
    {
        return $this->hasMany(TahunApcTarikh::class, 'ttahunapc_id', 'id');
    }
}
