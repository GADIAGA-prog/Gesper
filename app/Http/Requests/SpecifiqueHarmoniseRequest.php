<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpecifiqueHarmoniseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $specifiqueHarmoniseId = $this->route('specifique_harmonise')?->id ?? $this->route('specifique_harmonise');

        return [
            'emploi_code' => ['required', 'exists:emplois,code'],
            'zone_code' => [
                'required',
                'exists:zones,code',
                Rule::unique('specifiques_harmonises')
                    ->where(fn($q) => $q->where('emploi_code', $this->emploi_code))
                    ->ignore($specifiqueHarmoniseId),
            ],
            'montant_specifique_harmonise' => ['required', 'numeric', 'min:0'],
            'actif' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'actif' => $this->boolean('actif'),
        ]);
    }

    public function messages(): array
    {
        return [
            'emploi_code.required' => 'L’emploi est obligatoire.',
            'emploi_code.exists' => 'L’emploi sélectionné est invalide.',
            'zone_code.required' => 'La zone est obligatoire.',
            'zone_code.exists' => 'La zone sélectionnée est invalide.',
            'zone_code.unique' => 'Cette combinaison emploi / zone existe déjà.',
            'montant_specifique_harmonise.required' => 'Le montant du spécifique harmonisé est obligatoire.',
            'montant_specifique_harmonise.numeric' => 'Le montant du spécifique harmonisé doit être numérique.',
            'montant_specifique_harmonise.min' => 'Le montant du spécifique harmonisé doit être supérieur ou égal à 0.',
        ];
    }
}
