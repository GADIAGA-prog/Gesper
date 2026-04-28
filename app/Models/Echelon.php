<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Echelon extends Model
{
    protected $fillable = ['classe_id', 'code', 'libelle'];

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function indices()
    {
        return $this->hasMany(Indice::class);
    }
}
