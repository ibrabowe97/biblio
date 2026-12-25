<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

abstract class DomainRequest extends ReferenceRequest
{
    abstract protected function ignoreDomainId(): ?int;

    protected function prepareForValidation(): void
    {
        $this->normalizeNameAndSlug();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ignoreId = $this->ignoreDomainId();

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('domains', 'name')->ignore($ignoreId)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('domains', 'slug')->ignore($ignoreId)],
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
