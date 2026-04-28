<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeEnseignement extends Model
{
    protected $fillable = ['code', 'libelle'];

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}
