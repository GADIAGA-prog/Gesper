<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'code',
        'libelle'
    ];

    public function echelles()
    {
        return $this->hasMany(Echelle::class);
    }
}