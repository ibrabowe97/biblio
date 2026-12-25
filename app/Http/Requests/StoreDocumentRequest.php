<?php

namespace App\Http\Requests;

use App\Rules\ActiveReferenceExists;
use App\Rules\ValidPdfBinary;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canPublishDocuments() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'domain_id' => ['required', new ActiveReferenceExists('domains')],
            'publisher_id' => ['required', new ActiveReferenceExists('publishers')],
            'license_id' => ['required', new ActiveReferenceExists('licenses')],
            'license_attestation' => ['required', 'accepted'],
            'published_year' => ['required', 'integer', 'min:1450', 'max:'.((int) date('Y') + 1)],
            'description' => ['required', 'string', 'max:5000'],
            'pdf' => ['required', new ValidPdfBinary],
            'cover' => ['nullable', 'image', 'max:4096'],
            'page_count' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre du document est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'author.required' => "Le nom de l'auteur est obligatoire.",
            'author.max' => "Le nom de l'auteur ne peut pas dépasser 255 caractères.",
            'domain_id.required' => 'Veuillez sélectionner un domaine.',
            'publisher_id.required' => 'Veuillez sélectionner une maison d’édition ou un établissement.',
            'license_id.required' => 'Veuillez sélectionner une licence libre.',
            'license_attestation.required' => 'Vous devez attester détenir les droits de diffusion sous la licence sélectionnée.',
            'license_attestation.accepted' => 'Vous devez attester détenir les droits de diffusion sous la licence sélectionnée.',
            'published_year.required' => "L'année de publication est obligatoire.",
            'published_year.integer' => "L'année de publication doit être un nombre entier.",
            'published_year.min' => "L'année de publication doit être supérieure ou égale à 1450.",
            'published_year.max' => "L'année de publication est invalide.",
            'description.required' => 'La description du document est obligatoire.',
            'description.max' => 'La description ne peut pas dépasser 5000 caractères.',
            'pdf.required' => 'Le fichier PDF est obligatoire.',
            'cover.image' => 'La couverture doit être une image valide.',
            'cover.max' => "L'image de couverture ne doit pas dépasser 4 Mo.",
            'page_count.integer' => 'Le nombre de pages doit être un entier positif.',
            'page_count.min' => 'Le nombre de pages doit être au moins égal à 1.',
        ];
    }
}
