<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeEnseignant extends Model
{
    protected $table = 'type_enseignants';

    protected $fillable = [
        'code',
        'libelle',
    ];
}
