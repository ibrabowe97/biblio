<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLicenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'code' => mb_strtoupper(trim((string) $this->input('code', ''))),
            'url' => filled($this->input('url')) ? trim((string) $this->input('url')) : null,
            'description' => filled($this->input('description')) ? trim((string) $this->input('description')) : null,
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('licenses', 'name')],
            'code' => ['required', 'string', 'max:64', Rule::unique('licenses', 'code')],
            'url' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la licence est obligatoire.',
            'name.unique' => 'Cette licence existe déjà.',
            'code.required' => 'Le code de la licence est obligatoire.',
            'code.unique' => 'Ce code de licence est déjà utilisé.',
            'url.url' => "L'URL de référence n'est pas valide.",
        ];
    }
}
