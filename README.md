# BiblioHub — Bibliothèque Numérique Collaborative

Application web de bibliothèque numérique collaborative développée avec **Laravel 13**, **Tailwind CSS v4**, **Alpine.js**, **Lucide Icons** et **PDF.js**, conçue de bout en bout pour fonctionner nativement sur hébergement mutualisé **Namecheap Stellar (cPanel, PHP 8.3+, MariaDB)** sans Redis, Docker ni Supervisor.

---

## Aperçu de l'architecture

- **Front-office lecteur (`layouts.app`)** :
  - Catalogue public filtrable par recherche texte, **Domaine**, **Maison d'édition / Établissement**, **Licence libre** et **Année** via le composant `<x-smart-select>` (menu `<select>` natif jusqu'à 10 options, autocomplétion accessible au-delà de 10 options).
  - Couvertures générées avec effet de tranche de livre (`book-spine`) et motif SVG déterministe par domaine lorsqu'aucune couverture personnalisée n'est téléversée.
  - Fiche document détaillée, lecteur PDF plein écran **PDF.js** (`pdfjs-dist`) avec thèmes Clair / Sépia / Sombre, zoom et sauvegarde de la progression de lecture.
  - Espace personnel : **Ma liste de lecture**, **Mes favoris**, **Historique de lecture**, **Avis & notation interactive 1 à 5 étoiles**, **Notifications in-app** et **Mon profil**.
- **Parcours de publication sécurisé (Upload Gate)** :
  - Inscription libre par `username` + mot de passe (e-mail facultatif pour la lecture).
  - Pour déposer un PDF : compte **actif**, **e-mail vérifié**, **CGU acceptées** (`User::CURRENT_TERMS_VERSION`) et **attestation de licence libre** obligatoire.
  - Validation binaire stricte du fichier PDF (`%PDF-`, MIME réel) et stockage **strictement privé** dans `storage/app/private/pdfs` (jamais accessible via `public/storage`), servi uniquement via URL temporaire signée (`documents.pdf`) et autorisé par `DocumentPolicy::streamPdf`.
- **Portail d'administration & Back-office (`layouts.admin`)** :
  - **Portail d'administration** sur `/admin/connexion` : point d'entrée restreint, authentification sur un **garde de session `admin` isolé** (distinct du garde `web` lecteur), erreur générique anti-énumération et `noindex, nofollow`.
  - **Routing configurable** : mode `prefix` (défaut `/admin`) ou `subdomain` via `ADMIN_ROUTING_MODE` / `ADMIN_DOMAIN` dans `.env`.
  - Tableau de bord KPI et file de modération en 4 statuts (`pending`, `approved`, `changes_requested`, `rejected`) avec aperçu PDF.js intégré et 4 actions : **Approuver**, **Rejeter** (motif obligatoire), **Demander des changements** (motif obligatoire) et **Modifier puis valider**.
  - Gestion des **comptes clients** (suspension/réactivation/archivage avec motif), des **administrateurs** (protection du dernier administrateur actif), et CRUD des référentiels **Domaines**, **Maisons d'édition** et **Licences libres**.
  - Confirmation systématique de toute action sensible ou destructive (déconnexion, suppression, modération, suspension) via le composant accessible `<x-confirm-modal>`.
  - **Journal d'audit** (`audit_logs`) : chaque événement du Portail d'administration — connexion réussie (avec choix « Maintenir la session »), échec de connexion (username tenté, jamais le mot de passe), déconnexion et révocation de session (rôle/statut courants) — écrit une entrée **immuable** (append-only) avec acteur, action, cible, adresse IP, user-agent, détails JSON et date de création.
- **Contraintes hébergement mutualisé respectées** :
  - `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`
  - Notifications stockées en base de données (`database`), zéro dépendance à Redis, Meilisearch ou workers persistants.

---

## Comptes de démonstration (Seeders)

Après exécution des seeders (`php artisan migrate --seed`), le mot de passe commun de tous les comptes de démonstration est **`password`** :

| Nom d'utilisateur | Rôle | Statut & usage de test |
| :--- | :--- | :--- |
| `admin` | Administrateur | Actif, e-mail vérifié — accès complet au back-office via le **Portail** `/admin/connexion` |
| `admin2` | Administrateur | Actif, e-mail vérifié — second modérateur (test de gestion des admins), portail `/admin/connexion` |
| `lecteur_demo` | Client | Actif, e-mail vérifié, CGU acceptées — peut publier immédiatement, dispose de favoris, liste de lecture, historique, avis et notifications |
| `nouveau_lecteur` | Client | Actif, sans e-mail vérifié ni CGU acceptées — permet de tester immédiatement le portail de blocage avant dépôt PDF |
| `lecteur_suspendu` | Client | Suspendu avec motif explicite — permet de tester le blocage de connexion et la réactivation depuis `/admin/clients` |

Données référentielles et catalogue initial créés de manière idempotente :
- **14 domaines actifs** (`> 10` → déclenche le mode autocomplétion de `<x-smart-select>`)
- **14 maisons d'édition / établissements / organisations actifs** (`> 10` → déclenche l'autocomplétion)
- **6 licences libres actives** (`CC-BY-4.0`, `CC-BY-SA-4.0`, `CC0-1.0`, `MIT`, `GNU-FDL`, `PUBLIC-DOMAIN` — `<= 10` → menu `<select>` natif)
- **8 documents réalistes** répartis sur les 4 statuts (`4 approved`, `2 pending`, `1 changes_requested`, `1 rejected`) appuyés sur un PDF de démonstration multi-pages (`storage/app/private/pdfs/demo-sample.pdf`).

---

## Installation locale

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
php artisan serve
```

En développement avec rechargement à chaud Vite :

```bash
npm run dev
```

---

## Tests & qualité du code

Le projet inclut trois suites PHPUnit (**Unit**, **Feature**, **Regression**) exécutées sur SQLite en mémoire :

```bash
# Exécuter l'ensemble des suites (Unit + Feature + Regression)
php artisan test

# Exécuter une suite spécifique
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
php artisan test --testsuite=Regression

# Vérifier le formatage Laravel Pint
./vendor/bin/pint --test
```

---

## Build de production (Vite)

Sur hébergement mutualisé, compilez les assets en local avant transfert (Node.js n'est pas requis sur cPanel) :

```bash
npm run build
```

Les fichiers compilés sont générés dans `public/build/`.

---

## Déploiement sur Namecheap Stellar (cPanel)

1. **Préparer le build et les dépendances en local** :
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```
2. **Transférer le projet** (sans `node_modules/`, `.git/`, ni `.env` local) dans le dossier racine du domaine sur cPanel.
   - Le fichier `.htaccess` à la racine bloque tout accès HTTP direct à `.env`, `composer.*`, `package*.json`, `artisan`, `phpunit.xml`, `storage/`, `database/`, `.git/`, désactive l'indexation des répertoires (`Options -Indexes`) et redirige proprement le trafic vers `public/`.
   - Le fichier `public/.htaccess` assure le routage Laravel et la transmission des en-têtes `Authorization` et `X-XSRF-Token`.
3. **Créer la base MariaDB** dans cPanel (*MySQL® Databases*) et configurer le fichier `.env` de production :
   ```env
   APP_NAME=BiblioHub
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://votre-domaine.tld
   APP_LOCALE=fr
   APP_FALLBACK_LOCALE=fr

   DB_CONNECTION=mariadb
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cpaneluser_bibliohub
   DB_USERNAME=cpaneluser_dbuser
   DB_PASSWORD=votre_mot_de_passe_fort

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   FILESYSTEM_DISK=local
   ```
4. **Exécuter les commandes d'initialisation** depuis le Terminal cPanel ou SSH (PHP 8.3+) :
   ```bash
   php artisan key:generate --force
   php artisan storage:link
   php artisan migrate --force
   php artisan db:seed --force
   php artisan optimize
   ```
5. **Sécurité des fichiers PDF privés** :
   - Les fichiers PDF déposés sont conservés dans `storage/app/private/pdfs/` (disque `local`) et **ne sont jamais publiés** dans `public/storage/`.
   - Seules les couvertures publiques sont servies via le lien symbolique `public/storage` → `storage/app/public`.
   - Chaque lecture PDF passe par une URL temporaire signée vérifiant les droits d'accès (`DocumentPolicy::streamPdf`).
