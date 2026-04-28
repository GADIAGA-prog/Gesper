<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Echelle extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'categorie_id',
        'age_depart_retraite',
    ];

    protected $casts = [
        'age_depart_retraite' => 'integer',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function classes()
    {
        return $this->hasMany(Classe::class);
    }
    public function technicite()
    {
        return $this->hasOne(Technicite::class, 'echelle_code', 'code');
    }
}
