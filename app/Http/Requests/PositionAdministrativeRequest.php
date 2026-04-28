<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionAdministrativeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $positionAdministrativeId = $this->route('position_administrative')?->id ?? $this->route('position_administrative');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('positions_administratives', 'code')->ignore($positionAdministrativeId),
            ],
            'libelle' => ['required', 'string', 'max:255'],
            'nature' => ['required', Rule::in(['en_activite', 'sortie_temporaire', 'sortie_definitive'])],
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
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe deja.',
            'libelle.required' => 'Le libelle est obligatoire.',
            'nature.required' => 'La nature est obligatoire.',
            'nature.in' => 'La nature selectionnee est invalide.',
        ];
    }
}
