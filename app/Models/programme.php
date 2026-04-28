<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $fillable = ['code', 'libelle'];

    public function actions()
    {
        return $this->hasMany(Action::class);
    }
}