<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class LicenseRequest extends FormRequest
{
    abstract protected function defaultIsActive(): bool;

    abstract protected function ignoreLicenseId(): ?int;

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    protected function prepareForValidation(): void
    {
        $rawName = $this->input('name', '');
        $rawCode = $this->input('code', '');
        $rawUrl = $this->input('url');
        $rawDescription = $this->input('description');

        $this->merge([
            'name' => ($rawName === null || is_scalar($rawName)) ? trim((string) $rawName) : $rawName,
            'code' => ($rawCode === null || is_scalar($rawCode)) ? mb_strtoupper(trim((string) $rawCode)) : $rawCode,
            'url' => ($rawUrl === null || is_scalar($rawUrl))
                ? (filled($rawUrl) ? trim((string) $rawUrl) : null)
                : $rawUrl,
            'description' => ($rawDescription === null || is_scalar($rawDescription))
                ? (filled($rawDescription) ? trim((string) $rawDescription) : null)
                : $rawDescription,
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
