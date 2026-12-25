<?php

namespace App\Http\Requests\Concerns;

use App\Models\Document;
use App\Rules\ActiveReferenceExists;

trait DocumentValidationRules
{
    /**
     * @return array<string, mixed>
     */
    protected function baseDocumentRules(?Document $currentDocument = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'domain_id' => ['required', new ActiveReferenceExists('domains', $currentDocument?->domain_id)],
            'publisher_id' => ['required', new ActiveReferenceExists('publishers', $currentDocument?->publisher_id)],
            'license_id' => ['required', new ActiveReferenceExists('licenses', $currentDocument?->license_id)],
            'published_year' => ['required', 'integer', 'min:1450', 'max:'.((int) date('Y') + 1)],
            'description' => ['required', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'page_count' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function baseDocumentMessages(): array
    {
        return [
            'title.required' => 'Le titre du document est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'author.required' => "Le nom de l'auteur est obligatoire.",
            'author.max' => "Le nom de l'auteur ne peut pas dépasser 255 caractères.",
            'domain_id.required' => 'Veuillez sélectionner un domaine.',
            'publisher_id.required' => 'Veuillez sélectionner une maison d’édition ou un établissement.',
            'license_id.required' => 'Veuillez sélectionner une licence libre.',
            'published_year.required' => "L'année de publication est obligatoire.",
            'published_year.integer' => "L'année de publication doit être un nombre entier.",
            'published_year.min' => "L'année de publication doit être supérieure ou égale à 1450.",
            'published_year.max' => "L'année de publication est invalide.",
            'description.required' => 'La description du document est obligatoire.',
            'description.max' => 'La description ne peut pas dépasser 5000 caractères.',
            'cover.image' => 'La couverture doit être une image valide.',
            'cover.max' => "L'image de couverture ne doit pas dépasser 4 Mo.",
            'page_count.integer' => 'Le nombre de pages doit être un entier positif.',
            'page_count.min' => 'Le nombre de pages doit être au moins égal à 1.',
        ];
    }
}
