<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

abstract class LicenseRequest extends ReferenceRequest
{
    abstract protected function ignoreLicenseId(): ?int;

    protected function prepareForValidation(): void
    {
        $name = $this->normalizeScalar($this->input('name', ''));
        $code = $this->normalizeScalar($this->input('code', ''));
        $url = $this->normalizeScalar($this->input('url'));
        $description = $this->normalizeScalar($this->input('description'));

        $this->merge([
            'name' => $name,
            'code' => is_string($code) ? mb_strtoupper($code) : $code,
            'url' => $url === '' ? null : $url,
            'description' => $description === '' ? null : $description,
            'is_active' => $this->boolean('is_active', $this->defaultIsActive()),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ignoreId = $this->ignoreLicenseId();

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('licenses', 'name')->ignore($ignoreId)],
            'code' => ['required', 'string', 'max:64', Rule::unique('licenses', 'code')->ignore($ignoreId)],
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
