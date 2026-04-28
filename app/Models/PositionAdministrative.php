<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PositionAdministrative extends Model
{
    protected $table = 'positions_administratives';

    protected $fillable = [
        'code',
        'libelle',
        'nature',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function getNatureLabelAttribute(): string
    {
        return match ($this->nature) {
            'en_activite' => 'Activite',
            'sortie_temporaire' => 'Sortie temporaire',
            'sortie_definitive' => 'Sortie definitive',
            default => '',
        };
    }

    public function getEstEnActiviteAttribute(): bool
    {
        return $this->nature === 'en_activite';
    }
}
