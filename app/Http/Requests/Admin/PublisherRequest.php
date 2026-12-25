<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublisherType;
use Illuminate\Validation\Rule;

abstract class PublisherRequest extends ReferenceRequest
{
    abstract protected function ignorePublisherId(): ?int;

    protected function prepareForValidation(): void
    {
        $this->normalizeNameAndSlug();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ignoreId = $this->ignorePublisherId();

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('publishers', 'name')->ignore($ignoreId)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('publishers', 'slug')->ignore($ignoreId)],
            'type' => ['required', Rule::enum(PublisherType::class)],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => "Le nom de la maison d'édition est obligatoire.",
            'name.unique' => "Cette maison d'édition existe déjà.",
            'slug.required' => 'Le slug est obligatoire.',
            'slug.unique' => "Ce slug est déjà utilisé par une autre maison d'édition.",
            'type.required' => 'Le type est obligatoire.',
        ];
    }
}
