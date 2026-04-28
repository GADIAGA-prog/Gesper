<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocaliteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $localiteId = $this->route('localite')?->id ?? $this->route('localite');

        return [
            'zone_id' => ['required', 'exists:zones,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('localites')
                    ->where(fn($q) => $q->where('zone_id', $this->zone_id))
                    ->ignore($localiteId),
            ],
            'libelle' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'provinces' => ['nullable', 'string', 'max:255'],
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
            'zone_id.required' => 'La zone est obligatoire.',
            'zone_id.exists' => 'La zone sélectionnée est invalide.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code existe déjà pour cette zone.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ];
    }
}
