# CofinaTogoVitrine

Site vitrine de COFINA Togo : pages publiques de présentation de l'établissement et de ses offres
(services, simulateurs, carrières, blog, contact) et espace d'administration réservé à l'équipe pour
publier les contenus. L'application est une SPA Vue 3 servie par Laravel, qui expose aussi l'API
REST utilisée par l'administration.

## Fonctionnalités

### Site public

- Page d'accueil (bannière, solutions, appel à l'action, articles du blog).
- Pages « À propos », « Services » (packs, épargne et crédit), « Blog », « Carrières » et
  « Contact ».
- Simulateur de prêt et simulateur de dépôt à terme (DAT), calculés dans le navigateur.
- Convertisseur de devises.

### Espace d'administration

- Connexion par e-mail et mot de passe ; sans jeton de connexion, les pages d'administration
  renvoient vers la page de connexion (garde de navigation dans `resources/js/router/index.js`), et
  l'API vérifie le jeton Sanctum.
- Tableau de bord, gestion des offres d'emploi et rédaction d'articles de blog avec un éditeur de
  texte riche (Quill).

### API

API REST sous `/api` (`routes/api.php`) :

- `POST /api/auth/login` délivre un jeton Laravel Sanctum ; `GET /api/auth/data` et
  `DELETE /api/auth/logout` l'utilisent ;
- gestion des utilisateurs (`/api/users`, changement de mot de passe sur
  `PUT /api/users/update-password`), des articles (`/api/blogs`) et des offres d'emploi
  (`/api/job_offers`), avec des policies Laravel par ressource (`app/Policies`).

## Stack technique

- **Back-end** : PHP 8.2+, Laravel 12, Laravel Sanctum, `mawena/maravel` (modèles et contrôleurs
  d'API de base), Scribe (documentation de l'API).
- **Front-end** : Vue 3, Vue Router, Pinia, Tailwind CSS 4, Vite 7 (`laravel-vite-plugin`),
  Axios, `@vueup/vue-quill`, icônes `lucide-vue-next`.
- **Base de données** : toute base supportée par Laravel (configurée dans `.env`) ; les tests
  utilisent SQLite en mémoire.

## Prérequis

- PHP 8.2 ou plus récent et Composer 2.
- Node.js et npm (un `pnpm-lock.yaml` est aussi fourni pour pnpm).
- Une base de données (MySQL, MariaDB, PostgreSQL ou SQLite).

## Installation

```bash
git clone git@github.com:COFINA-TOGO/CofinaTogoVitrine.git
cd CofinaTogoVitrine
composer install
cp .env.example .env
php artisan key:generate
# renseigner la connexion à la base dans .env, puis :
php artisan migrate
npm install
npm run build
```

Le script Composer `composer run setup` enchaîne les mêmes étapes (installation, `.env`, clé,
migrations, `npm install`, `npm run build`).

Pour créer un premier compte, `php artisan db:seed` ajoute un utilisateur de test
(`test@example.com`) via la fabrique `UserFactory`.

## Configuration

Variables principales du fichier `.env` (voir `.env.example`) :

| Variable | Rôle |
| --- | --- |
| `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` | Application Laravel |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Base de données |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK` | Sessions, cache, files d'attente, stockage |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Envoi d'e-mails |
| `VITE_API_URL` | URL de base de l'API appelée par le front (à défaut : `/api`) |

## Utilisation

Développement (serveur Laravel, file d'attente, journaux et Vite en parallèle) :

```bash
composer run dev
```

Ou séparément :

```bash
php artisan serve
npm run dev
```

Build de production des assets :

```bash
npm run build
```

Toutes les URL non-API sont servies par la vue `welcome` (route « attrape-tout » de
`routes/web.php`) ; la navigation est ensuite gérée par Vue Router.

La documentation de l'API est générée par Scribe (`php artisan scribe:generate`) et configurée sur
`/docs` (`config/scribe.php`).

## Structure du projet

```
app/Http/Controllers/API/   Contrôleurs de l'API (auth, utilisateurs, blog, offres d'emploi…)
app/Models/                 Modèles Eloquent
app/Policies/               Règles d'autorisation par ressource
database/migrations/        Schéma de la base
routes/api.php              Routes de l'API
routes/web.php              Route unique qui sert la SPA
resources/js/               SPA Vue 3 : views/website (site public), views/admin (administration),
                            components, layouts, router, stores, utils/api.js (client Axios)
resources/views/            Vue Blade `welcome` qui charge la SPA
```

## Tests

```bash
composer test
# ou
php artisan test
```

Les tests PHPUnit (`tests/Feature`, `tests/Unit`) tournent sur SQLite en mémoire (`phpunit.xml`).

## Licence

Aucune licence n'est déclarée dans ce dépôt.
