<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\DocumentValidationRules;
use App\Models\Document;
use App\Rules\ValidPdfBinary;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    use DocumentValidationRules;

    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof Document && $this->user()?->can('update', $document);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->baseDocumentRules(), [
            'pdf' => ['nullable', new ValidPdfBinary],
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
