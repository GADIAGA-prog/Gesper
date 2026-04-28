<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AstreinteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $astreinteId = $this->route('astreinte')?->id ?? $this->route('astreinte');

        return [
            'emploi_code' => ['required', 'exists:emplois,code'],
            'zone_code' => [
                'required',
                'exists:zones,code',
                Rule::unique('astreintes')
                    ->where(fn($q) => $q->where('emploi_code', $this->emploi_code))
                    ->ignore($astreinteId),
            ],
            'montant_astreinte' => ['required', 'numeric', 'min:0'],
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
            'montant_astreinte.required' => 'Le montant de l’astreinte est obligatoire.',
            'montant_astreinte.numeric' => 'Le montant de l’astreinte doit être numérique.',
            'montant_astreinte.min' => 'Le montant de l’astreinte doit être supérieur ou égal à 0.',
        ];
    }
}
