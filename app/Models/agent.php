<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Agent extends Model
{
    use SoftDeletes;

    public const ALLOCATION_FAMILIALE_PAR_ENFANT = 2000;

    protected $fillable = [
        'matricule',
        'cle',
        'nom',
        'prenoms',
        'sexe',
        'date_naissance',
        'date_integration',
        'date_effet_emploi',
        'emploi_id',
        'indice_id',
        'fonction_id',
        'position_id',
        'structure_id',
        'niveau3_id',
        'niveau4_id',
        'localite_id',
        'type_enseignement_id',
        'specialite_id',
        'statut',
        'nb_enfants',
        'en_classe',
        'allocation_familiale',
        'exploitation_reseau',
        'volume_horaire_du',
        'volume_horaire_assure',
        'distinction_honorifique',
        'contact',
        'localite',
        'date_retraite',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_integration' => 'date',
        'date_effet_emploi' => 'date',
        'date_retraite' => 'date',
        'en_classe' => 'boolean',
        'allocation_familiale' => 'float',
        'exploitation_reseau' => 'float',
        'volume_horaire_du' => 'float',
        'volume_horaire_assure' => 'float',
    ];

    public function emploi()
    {
        return $this->belongsTo(Emploi::class);
    }

    public function fonction()
    {
        return $this->belongsTo(Fonction::class);
    }

    public function position()
    {
        return $this->belongsTo(PositionAdministrative::class, 'position_id');
    }

    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }

    public function indice()
    {
        return $this->belongsTo(Indice::class);
    }

    public function niveau4()
    {
        return $this->belongsTo(Niveau4::class);
    }

    public function niveau3()
    {
        return $this->belongsTo(Niveau3::class, 'niveau3_id');
    }

    public function typeEnseignement()
    {
        return $this->belongsTo(TypeEnseignement::class, 'type_enseignement_id');
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function localiteItem()
    {
        return $this->belongsTo(Localite::class, 'localite_id');
    }

    public function sorties()
    {
        return $this->hasMany(Sortie::class);
    }

    public function getIndiceValueAttribute()
    {
        return optional($this->indice)->indice ?? 0;
    }

    public function getSoldeIndiciaireAttribute()
    {
        return optional($this->indice)->solde_indiciaire ?? 0;
    }

    public function getCarfoAttribute()
    {
        return optional($this->indice)->carfo ?? 0;
    }

    public function getIndemniteFonctionAttribute()
    {
        return optional($this->fonction)->indemnite ?? 0;
    }

    public function getIrAttribute()
    {
        return optional($this->indice)->ir ?? 0;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_naissance ? Carbon::parse($this->date_naissance)->age : null;
    }

    public function getAgeDepartRetraiteAttribute(): ?int
    {
        return optional(optional(optional(optional($this->indice)->echelon)->classe)->echelle)->age_depart_retraite;
    }

    public function getAllocationFamilialeAttribute($value): float
    {
        return $this->calculateAllocationFamiliale();
    }

    public function getCategorieCodeAttribute(): ?string
    {
        return optional(optional(optional(optional($this->indice)->echelon)->classe)->echelle)->categorie?->code;
    }

    public function getEchelleCodeAttribute(): ?string
    {
        return optional(optional(optional($this->indice)->echelon)->classe)->echelle?->code;
    }

    public function getClasseCodeAttribute(): ?string
    {
        return optional(optional($this->indice)->echelon)->classe?->code;
    }

    public function getEchelonCodeAttribute(): ?string
    {
        return optional($this->indice)->echelon?->code;
    }

    public function getProgrammeLibelleAttribute(): ?string
    {
        return optional(optional(optional($this->niveau4)->action)->programme)->libelle
            ?? optional(optional($this->structure)->programme)->libelle;
    }

    public function getActionLibelleAttribute(): ?string
    {
        return optional(optional($this->niveau4)->action)->libelle
            ?? optional(optional($this->structure)->action)->libelle;
    }

    public function getResolvedNiveau3Attribute(): ?Niveau3
    {
        return $this->niveau4?->niveau3 ?? $this->niveau3;
    }

    public function getResolvedNiveauLibelleAttribute(): ?string
    {
        return $this->niveau4?->libelle ?? $this->resolved_niveau3?->libelle;
    }

    public function getResolvedNiveauCodeAttribute(): ?string
    {
        return $this->niveau4?->code ?? $this->resolved_niveau3?->code;
    }

    public function resolveLocalite(): ?Localite
    {
        $niveau3 = $this->resolved_niveau3;

        if ($niveau3 && ! Str::startsWith((string) $niveau3->code, 'BF')) {
            return Niveau3::ouagadougou();
        }

        return $this->niveau4?->localite
            ?? $niveau3?->resolveLocalite()
            ?? $this->localiteItem;
    }

    public function getResolvedLocaliteLibelleAttribute(): ?string
    {
        return $this->resolveLocalite()?->libelle ?? $this->localite;
    }

    public function getResolvedLocaliteCodeAttribute(): ?string
    {
        return $this->resolveLocalite()?->code;
    }

    public function getTotalBrutAttribute()
    {
        return $this->solde_indiciaire
            + $this->ir
            + $this->carfo
            + $this->indemnite_fonction
            + ($this->exploitation_reseau ?? 0)
            + ($this->allocation_familiale ?? 0);
    }

    public function calculateAllocationFamiliale(): float
    {
        return max(0, (int) ($this->nb_enfants ?? 0)) * self::ALLOCATION_FAMILIALE_PAR_ENFANT;
    }

    public static function resolveDateRetraiteValue($dateNaissance, ?Indice $indice = null): ?string
    {
        $retirementAge = optional(optional(optional($indice?->echelon)->classe)->echelle)->age_depart_retraite;

        if (blank($dateNaissance) || blank($retirementAge)) {
            return null;
        }

        return Carbon::parse($dateNaissance)
            ->addYears((int) $retirementAge)
            ->toDateString();
    }

    public function calculateDateRetraite(?Indice $indice = null): ?string
    {
        return self::resolveDateRetraiteValue($this->date_naissance, $indice ?? $this->indice);
    }

    public static function resolveLocaliteValue(?Niveau3 $niveau3 = null, ?Niveau4 $niveau4 = null, ?Localite $fallback = null): ?Localite
    {
        $resolvedNiveau3 = $niveau4?->niveau3 ?? $niveau3;

        if ($resolvedNiveau3 && ! Str::startsWith((string) $resolvedNiveau3->code, 'BF')) {
            return Niveau3::ouagadougou();
        }

        return $niveau4?->localite
            ?? $resolvedNiveau3?->resolveLocalite()
            ?? $fallback;
    }
}
