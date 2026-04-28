<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technicite extends Model
{
    protected $table = 'technicites';

    protected $fillable = [
        'echelle_code',
        'montant_technicite',
        'actif',
    ];

    protected $casts = [
        'montant_technicite' => 'float',
        'actif' => 'boolean',
    ];

    public function echelle()
    {
        return $this->belongsTo(Echelle::class, 'echelle_code', 'code');
    }
}
