# BiblioHub — Bibliothèque Numérique Collaborative

Application web de bibliothèque numérique collaborative développée avec **Laravel 13**, **Tailwind CSS**, **Alpine.js**, **Lucide Icons** et **PDF.js**, pensée pour un déploiement simple sur hébergement mutualisé **Namecheap Stellar (cPanel, PHP 8.3+, MariaDB)**.

## Stack technique

- **Backend** : Laravel 13 (PHP 8.3+)
- **Base de données** : MariaDB (`DB_CONNECTION=mariadb`)
- **Frontend** : Blade, Tailwind CSS v4 (Vite), Alpine.js, Lucide Icons
- **Lecteur PDF** : PDF.js (`pdfjs-dist`)
- **Contraintes mutualisé** : `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, PDFs stockés en privé (`storage/app/private/pdfs`) et servis via contrôleur sécurisé.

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

Comptes de démonstration créés par le seeder :
- **Utilisateur** : `lecteur_demo` / `password`
- **Administrateur** : `admin` / `password`

## Déploiement sur Namecheap Stellar (cPanel)

1. Construire les assets en local :
   ```bash
   npm run build
   ```
2. Installer les dépendances de production :
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. Transférer le projet (hors `node_modules`) dans le dossier du domaine sur cPanel. Le fichier `.htaccess` à la racine redirige automatiquement vers `/public`.
4. Configurer `.env` avec vos identifiants MariaDB cPanel :
   ```env
   APP_ENV=production
   APP_DEBUG=false
   DB_CONNECTION=mariadb
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   ```
5. Exécuter via le Terminal cPanel ou SSH :
   ```bash
   php artisan key:generate --force
   php artisan storage:link
   php artisan migrate --force
   php artisan db:seed --force
   php artisan optimize
   ```
