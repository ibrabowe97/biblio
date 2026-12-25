<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreDomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'name' => $name,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($name),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('domains', 'name')],
            'slug' => ['required', 'string', 'max:255', Rule::unique('domains', 'slug')],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du domaine est obligatoire.',
            'name.unique' => 'Ce nom de domaine existe déjà.',
            'slug.required' => 'Le slug est obligatoire.',
            'slug.unique' => 'Ce slug est déjà utilisé par un autre domaine.',
        ];
    }
}
