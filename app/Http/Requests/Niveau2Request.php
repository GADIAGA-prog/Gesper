<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Niveau2Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $niveau2Id = $this->route('niveau2')?->id ?? $this->route('niveau2');

        return [
            'niveau1_id' => ['required', 'exists:groupage_niveau1,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('niveau2')
                    ->where(fn($q) => $q->where('niveau1_id', $this->niveau1_id))
                    ->ignore($niveau2Id),
            ],
            'libelle' => ['required', 'string', 'max:255'],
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
            'niveau1_id.required' => 'Le niveau 1 est obligatoire.',
            'niveau1_id.exists' => 'Le niveau 1 sélectionné est invalide.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe déjà pour ce niveau 1.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ];
    }
}