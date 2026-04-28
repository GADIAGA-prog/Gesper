<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau1 extends Model
{
    protected $table = 'groupage_niveau1';

    protected $fillable = [
        'code',
        'libelle',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function niveaux2()
    {
        return $this->hasMany(Niveau2::class, 'niveau1_id');
    }
}