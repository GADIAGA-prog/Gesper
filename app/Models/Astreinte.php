<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Astreinte extends Model
{
    protected $table = 'astreintes';

    protected $fillable = [
        'emploi_code',
        'zone_code',
        'montant_astreinte',
        'actif',
    ];

    protected $casts = [
        'montant_astreinte' => 'float',
        'actif' => 'boolean',
    ];

    public function emploi()
    {
        return $this->belongsTo(Emploi::class, 'emploi_code', 'code');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_code', 'code');
    }
}
