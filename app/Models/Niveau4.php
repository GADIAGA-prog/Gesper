<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau4 extends Model
{
    protected $table = 'niveau4';

    protected $fillable = [
        'niveau3_id',
        'action_id',
        'localite_id',
        'code',
        'libelle',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function niveau3()
    {
        return $this->belongsTo(Niveau3::class, 'niveau3_id');
    }

    public function action()
    {
        return $this->belongsTo(Action::class, 'action_id');
    }

    public function localite()
    {
        return $this->belongsTo(Localite::class, 'localite_id');
    }

    public function getResolvedLocaliteIdAttribute(): ?int
    {
        return $this->resolveLocalite()?->id;
    }

    public function getResolvedLocaliteLibelleAttribute(): ?string
    {
        return $this->resolveLocalite()?->libelle;
    }

    public function resolveLocalite(): ?Localite
    {
        $niveau3 = $this->niveau3;

        if (! $niveau3) {
            return $this->localite;
        }

        if ($ouagadougou = $niveau3->resolveLocalite()) {
            if ($niveau3->resolved_localite_id !== $niveau3->localite_id) {
                return $ouagadougou;
            }
        }

        return $this->localite ?? $niveau3->resolveLocalite();
    }
}
