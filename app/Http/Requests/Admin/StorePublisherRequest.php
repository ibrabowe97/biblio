<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublisherType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePublisherRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', Rule::unique('publishers', 'name')],
            'slug' => ['required', 'string', 'max:255', Rule::unique('publishers', 'slug')],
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
