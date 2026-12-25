<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublisherType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class PublisherRequest extends FormRequest
{
    abstract protected function defaultIsActive(): bool;

    abstract protected function ignorePublisherId(): ?int;

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    protected function prepareForValidation(): void
    {
        $rawName = $this->input('name', '');
        $rawSlug = $this->input('slug', '');

        $name = ($rawName === null || is_scalar($rawName))
            ? trim((string) $rawName)
            : $rawName;

        if ($rawSlug === null || is_scalar($rawSlug)) {
            $trimmedSlug = trim((string) $rawSlug);
            $slug = $trimmedSlug !== ''
                ? Str::slug($trimmedSlug)
                : (is_string($name) ? Str::slug($name) : '');
        } else {
            $slug = $rawSlug;
        }

        $this->merge([
            'name' => $name,
            'slug' => $slug,
            'is_active' => $this->boolean('is_active', $this->defaultIsActive()),
        ]);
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
