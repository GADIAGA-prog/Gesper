<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TechniciteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $techniciteId = $this->route('technicite')?->id ?? $this->route('technicite');

        return [
            'echelle_code' => [
                'required',
                'exists:echelles,code',
                Rule::unique('technicites', 'echelle_code')->ignore($techniciteId),
            ],
            'montant_technicite' => ['required', 'numeric', 'min:0'],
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
            'echelle_code.required' => 'L’échelle est obligatoire.',
            'echelle_code.exists' => 'L’échelle sélectionnée est invalide.',
            'echelle_code.unique' => 'Cette échelle possède déjà une technicité.',
            'montant_technicite.required' => 'Le montant est obligatoire.',
            'montant_technicite.numeric' => 'Le montant doit être numérique.',
            'montant_technicite.min' => 'Le montant doit être supérieur ou égal à 0.',
        ];
    }
}
