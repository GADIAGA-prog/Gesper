<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Niveau3Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $niveau3Id = $this->route('niveau3')?->id ?? $this->route('niveau3');

        return [
            'niveau2_id' => ['required', 'exists:niveau2,id'],
            'localite_id' => ['nullable', 'exists:localites,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('niveau3')
                    ->where(fn($q) => $q->where('niveau2_id', $this->niveau2_id))
                    ->ignore($niveau3Id),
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
            'niveau2_id.required' => 'Le niveau 2 est obligatoire.',
            'niveau2_id.exists' => 'Le niveau 2 sélectionné est invalide.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe déjà pour ce niveau 2.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ];
    }
}
