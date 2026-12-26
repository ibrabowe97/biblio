<?php

namespace App\Http\Controllers;

use App\Models\License;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function features(): View
    {
        return view('pages.features');
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function faq(): View
    {
        $faqItems = [
            [
                'q' => "L'accès aux ouvrages est-il entièrement gratuit ?",
                'a' => 'Oui. La consultation du catalogue et la lecture dans le lecteur PDF intégré sont entièrement gratuites et sans publicité. Tous les ouvrages sont diffusés sous licences libres ou relèvent du domaine public.',
            ],
            [
                'q' => "Quelles informations sont demandées lors de l'inscription ?",
                'a' => "Uniquement votre nom complet, un identifiant de votre choix et un mot de passe. Aucune adresse e-mail ni donnée sensible n'est requise pour lire, enregistrer vos favoris ou suivre votre historique.",
            ],
            [
                'q' => 'Quels sont les prérequis pour publier un document ?',
                'a' => "Pour publier un ouvrage, il suffit d'être connecté, de vérifier votre adresse e-mail une première fois, d'accepter les CGU et Conditions d'utilisation, puis de sélectionner la licence libre applicable à votre document.",
            ],
            [
                'q' => 'Comment fonctionne le lecteur PDF et la reprise de page ?',
                'a' => "Les ouvrages s'ouvrent directement dans un lecteur épuré intégré à votre navigateur (avec modes Clair, Sépia et Sombre). Votre numéro de page est enregistré automatiquement afin que vous puissiez reprendre exactement là où vous vous êtes arrêté.",
            ],
            [
                'q' => 'Quelles licences libres sont acceptées sur la plateforme ?',
                'a' => 'La plateforme accepte les licences ouvertes reconnues : CC BY 4.0, CC BY-SA 4.0, CC0, MIT, GNU FDL ainsi que les œuvres appartenant au Domaine Public.',
            ],
            [
                'q' => 'Comment les documents publiés sont-ils vérifiés ?',
                'a' => "Chaque dépôt passe par une modération éditoriale avant sa mise en ligne publique afin de vérifier la lisibilité du PDF, l'exactitude des métadonnées et la conformité de la licence libre déclarée.",
            ],
        ];

        return view('pages.faq', [
            'faqItems' => $faqItems,
        ]);
    }

    public function licenses(): View
    {
        $licenses = License::query()
            ->active()
            ->orderBy('name')
            ->get();

        return view('pages.licenses', [
            'licenses' => $licenses,
        ]);
    }
}
