<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    protected $fillable = [
        'programme_id',
        'code',
        'libelle'
    ];

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function niveau41()
    {
        return $this->hasMany(Niveau4::class);
    }
}