<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecifiqueHarmonise extends Model
{
    protected $table = 'specifiques_harmonises';

    protected $fillable = [
        'emploi_code',
        'zone_code',
        'montant_specifique_harmonise',
        'actif',
    ];

    protected $casts = [
        'montant_specifique_harmonise' => 'float',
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
