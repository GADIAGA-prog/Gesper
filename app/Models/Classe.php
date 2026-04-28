<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'echelle_id'
    ];

    public function echelle()
    {
        return $this->belongsTo(Echelle::class);
    }

    public function echelons()
    {
        return $this->hasMany(Echelon::class);
    }
}