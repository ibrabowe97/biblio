<?php

namespace App\Http\Requests\Admin;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;

class RequestChangesDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof Document && (bool) $this->user()?->can('moderate', $document);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'moderation_note' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'moderation_note.required' => 'La note précisant les modifications demandées est obligatoire.',
            'moderation_note.max' => 'La note de modification ne peut pas dépasser 2000 caractères.',
        ];
    }
}
