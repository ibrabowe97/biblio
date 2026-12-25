<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\DocumentValidationRules;
use App\Rules\ValidPdfBinary;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    use DocumentValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->canPublishDocuments() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->baseDocumentRules(), [
            'license_attestation' => ['required', 'accepted'],
            'pdf' => ['required', new ValidPdfBinary],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseDocumentMessages(), [
            'license_attestation.required' => 'Vous devez attester détenir les droits de diffusion sous la licence sélectionnée.',
            'license_attestation.accepted' => 'Vous devez attester détenir les droits de diffusion sous la licence sélectionnée.',
            'pdf.required' => 'Le fichier PDF est obligatoire.',
        ]);
    }
}
