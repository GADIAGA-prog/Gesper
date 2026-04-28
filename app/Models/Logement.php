<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logement extends Model
{
    protected $table = 'logements';

    protected $fillable = [
        'categorie_id',
        'enseignant',
        'type_enseignant',
        'montant_logement',
        'actif',
    ];

    protected $casts = [
        'enseignant' => 'boolean',
        'actif' => 'boolean',
        'montant_logement' => 'float',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function getEnseignantLabelAttribute(): string
    {
        return $this->enseignant ? 'Oui' : 'Non';
    }

    public function getTypeEnseignantLabelAttribute(): string
    {
        if (! $this->enseignant) {
            return 'Non applicable';
        }

        return $this->type_enseignant === 'classe' ? 'En classe' : 'Hors classe';
    }
}
