<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau2 extends Model
{
    protected $table = 'niveau2';

    protected $fillable = [
        'niveau1_id',
        'code',
        'libelle',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function niveau1()
    {
        return $this->belongsTo(Niveau1::class, 'niveau1_id');
    }

    public function niveaux3()
    {
        return $this->hasMany(Niveau3::class, 'niveau2_id');
    }
}