<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\DocumentValidationRules;
use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;

class AdminUpdateDocumentRequest extends FormRequest
{
    use DocumentValidationRules;

    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof Document && (bool) $this->user()?->can('update', $document);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->baseDocumentRules(), [
            'approve_after_save' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->baseDocumentMessages();
    }
}
