<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indice extends Model
{
    protected $fillable = [
        'echelon_id',
        'indice',
        'solde_indiciaire',
        'ir',
        'carfo',
    ];

    protected $casts = [
        'indice' => 'integer',
        'solde_indiciaire' => 'float',
        'ir' => 'float',
        'carfo' => 'float',
    ];

    public function echelon()
    {
        return $this->belongsTo(Echelon::class);
    }
}
