<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Niveau4Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $niveau4Id = $this->route('niveau4')?->id ?? $this->route('niveau4');

        return [
            'niveau3_id' => ['required', 'exists:niveau3,id'],
            'action_id' => ['required', 'exists:actions,id'],
            'localite_id' => ['nullable', 'exists:localites,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('niveau4')
                    ->where(fn ($q) => $q->where('niveau3_id', $this->niveau3_id)->where('action_id', $this->action_id))
                    ->ignore($niveau4Id),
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
            'niveau3_id.required' => 'Le niveau 3 est obligatoire.',
            'niveau3_id.exists' => 'Le niveau 3 selectionne est invalide.',
            'action_id.required' => 'L action est obligatoire.',
            'action_id.exists' => 'L action selectionnee est invalide.',
            'localite_id.exists' => 'La localite selectionnee est invalide.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe deja pour ce niveau 3 et cette action.',
            'libelle.required' => 'Le libelle est obligatoire.',
        ];
    }
}
