<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LogementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $logementId = $this->route('logement')?->id ?? $this->route('logement');
        $enseignant = $this->boolean('enseignant');
        $enClasse = $enseignant ? $this->boolean('en_classe') : false;
        $typeEnseignant = $enseignant && $enClasse ? 'classe' : 'bureau';

        return [
            'categorie_id' => ['required', 'exists:categories,id'],
            'enseignant' => ['required', 'boolean'],
            'en_classe' => ['nullable', 'boolean'],
            'type_enseignant' => [
                'required',
                Rule::in(['classe', 'bureau']),
                Rule::unique('logements')
                    ->where(
                        fn ($q) => $q
                            ->where('categorie_id', $this->categorie_id)
                            ->where('enseignant', $enseignant)
                            ->where('type_enseignant', $typeEnseignant)
                    )
                    ->ignore($logementId),
            ],
            'montant_logement' => ['required', 'numeric', 'min:0'],
            'actif' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $enseignant = $this->boolean('enseignant');
        $enClasse = $enseignant ? $this->boolean('en_classe') : false;

        $this->merge([
            'enseignant' => $enseignant,
            'en_classe' => $enClasse,
            'actif' => $this->boolean('actif'),
            'type_enseignant' => $enseignant && $enClasse ? 'classe' : 'bureau',
        ]);
    }

    public function messages(): array
    {
        return [
            'categorie_id.required' => 'La categorie est obligatoire.',
            'categorie_id.exists' => 'La categorie selectionnee est invalide.',
            'enseignant.required' => 'Le champ enseignant est obligatoire.',
            'montant_logement.required' => 'Le montant du logement est obligatoire.',
            'montant_logement.numeric' => 'Le montant du logement doit etre numerique.',
            'montant_logement.min' => 'Le montant du logement doit etre superieur ou egal a 0.',
            'type_enseignant.unique' => 'Ce montant de logement existe deja pour cette categorie et cette situation.',
        ];
    }
}
