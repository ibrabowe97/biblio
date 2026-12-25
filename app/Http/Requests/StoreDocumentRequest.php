<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'domain_id' => ['required', 'exists:domains,id'],
            'publisher' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'min:1450', 'max:'.((int) date('Y') + 1)],
            'description' => ['required', 'string', 'max:5000'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:51200'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'page_count' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
