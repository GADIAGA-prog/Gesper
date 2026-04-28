<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Localite extends Model
{
    protected $fillable = [
        'zone_id',
        'code',
        'libelle',
        'region',
        'provinces',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}
