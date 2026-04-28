<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Niveau1Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $niveau1Id = $this->route('niveau1')?->id ?? $this->route('niveau1');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('groupage_niveau1', 'code')->ignore($niveau1Id),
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
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe déjà.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ];
    }
}