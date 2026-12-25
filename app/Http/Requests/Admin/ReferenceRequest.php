<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

abstract class ReferenceRequest extends FormRequest
{
    abstract protected function defaultIsActive(): bool;

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    protected function normalizeScalar(mixed $value): mixed
    {
        return ($value === null || is_scalar($value))
            ? trim((string) $value)
            : $value;
    }

    protected function normalizeNameAndSlug(): void
    {
        $name = $this->normalizeScalar($this->input('name', ''));
        $rawSlug = $this->normalizeScalar($this->input('slug', ''));

        if (is_string($rawSlug)) {
            $slug = $rawSlug !== ''
                ? Str::slug($rawSlug)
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
}
