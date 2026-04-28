<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Niveau3 extends Model
{
    protected $table = 'niveau3';

    protected $fillable = [
        'niveau2_id',
        'localite_id',
        'code',
        'libelle',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function niveau2()
    {
        return $this->belongsTo(Niveau2::class, 'niveau2_id');
    }

    public function niveaux4()
    {
        return $this->hasMany(Niveau4::class, 'niveau3_id');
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
        if (! Str::startsWith((string) $this->code, 'BF')) {
            return self::ouagadougou();
        }

        return $this->localite;
    }

    public static function resolveLocaliteId(string $code, ?int $localiteId = null): ?int
    {
        if (! Str::startsWith($code, 'BF')) {
            return self::ouagadougou()?->id;
        }

        return $localiteId;
    }

    public static function ouagadougou(): ?Localite
    {
        static $localite;

        if ($localite === null) {
            $localite = Localite::query()->where('libelle', 'Ouagadougou')->first();
        }

        return $localite;
    }
}
