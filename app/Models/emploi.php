<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emploi extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'enseignant',
        'actif'
    ];
}