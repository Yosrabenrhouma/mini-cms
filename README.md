# Mini-CMS

## Description

Mini-CMS est un petit gestionnaire de contenu construit avec Laravel. Il propose un site public (articles publiés, catégories, archives), un espace d'administration pour les catégories et les tags, et une API JSON qui expose les mêmes données. Les articles sont écrits par des utilisateurs identifiés : un auteur ne modifie que ses propres articles, un administrateur gère tout le contenu.

## Fonctionnalités

- Site public : liste des articles publiés, détail d'un article, filtre par catégorie et archives par année.
- Authentification : inscription, connexion, déconnexion ; brouillons visibles seulement par leur auteur et les administrateurs.
- Back-office : CRUD des catégories et des tags réservé aux administrateurs (`admin` middleware et Gates).
- Articles : création, modification, suppression et bascule de publication protégées par `PostPolicy`.
- API en lecture : articles paginés et filtrables par catégorie et par tag, catégories et tags avec leur nombre d'articles publiés.
- API en écriture : création, modification et suppression d'articles avec un jeton Sanctum, les mêmes Form Requests et la même Policy que le site.
- Tests Pest : site, autorisations, API en lecture et API en écriture.

## Installation

Prérequis : PHP 8.3+, Composer, Node.js LTS et Git.

### Bash

```bash
git clone https://github.com/Yosrabenrhouma/mini-cms.git
cd mini-cms
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan test
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/Yosrabenrhouma/mini-cms.git
cd mini-cms
composer install
npm install
copy .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan test
composer run dev
```

L'application utilise SQLite : `database/database.sqlite` est créé à vide avant la migration. `composer run dev` lance le serveur sur http://localhost:8000, la file d'attente et Vite. Pour uniquement le serveur : `php artisan serve`. Sans `npm run build`, la page échoue avec « Unable to locate file in Vite manifest ».

## Comptes de test

Le seeder crée les comptes suivants (mot de passe commun : `password`) :

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `test@example.com` | `password` |
| Auteur | e-mail aléatoire généré par la fabrique | `password` |

Les e-mails des deux auteurs sont aléatoires : `php artisan tinker --execute 'App\Models\User::where("role", "author")->pluck("email");'` les affiche. La base de démonstration contient aussi 3 catégories, des tags et 12 articles, dont 9 publiés.

## API

### Endpoints

| Méthode | URI | Accès | Réponse |
|---|---|---|---|
| POST | `/api/login` | Public | `201` avec `token` et `token_type` |
| POST | `/api/logout` | Jeton | `204`, révoque le jeton courant |
| GET | `/api/user` | Jeton | `200`, utilisateur courant |
| GET | `/api/posts` | Public | `200`, paginé ; filtres `?category=<slug>&tag=<slug>&per_page=` |
| GET | `/api/posts/{post}` | Public | `200`, `404` si absent |
| POST | `/api/posts` | Jeton | `201`, `401`, `422` |
| PUT/PATCH | `/api/posts/{post}` | Jeton + Policy | `200`, `401`, `403`, `404`, `422` |
| DELETE | `/api/posts/{post}` | Jeton + Policy | `204`, `401`, `403`, `404` |
| GET | `/api/categories` | Public | `200`, avec `posts_count` |
| GET | `/api/categories/{category}` | Public | `200`, `404` si absente |
| GET | `/api/tags` | Public | `200`, avec `posts_count` |
| GET | `/api/tags/{tag}` | Public | `200`, `404` si absent |

Les réponses sont enveloppées dans `data`. Seule la liste des articles est paginée (`links` et `meta`).

### Authentification par jeton

`POST /api/login` vérifie l'e-mail et le mot de passe, puis renvoie un jeton Sanctum en clair (`1|...`), affiché une seule fois. Le client l'envoie ensuite dans chaque requête protégée :

```
Authorization: Bearer VOTRE_JETON
```

La base ne garde que l'empreinte SHA-256 du jeton, dans `personal_access_tokens`. `POST /api/logout` supprime le jeton de la requête courante : il ne fonctionne plus. Un jeton n'expire pas par défaut ; il reste valide jusqu'à sa révocation.

### Codes d'erreur

| Code | Sens | Exemple |
|---|---|---|
| `200` | Lecture ou modification réussie | `GET /api/posts` |
| `201` | Ressource créée | `POST /api/posts` |
| `204` | Suppression ou déconnexion réussie, sans corps | `DELETE /api/posts/{post}` |
| `401` | Jeton absent ou invalide (`Unauthenticated.`) | `POST /api/posts` sans en-tête |
| `403` | Jeton valide mais action interdite par la Policy | modifier l'article d'un autre auteur |
| `404` | Ressource inconnue | `GET /api/tags/999999` |
| `422` | Validation échouée (messages en français) | titre vide, slug déjà pris, filtre inconnu |

### Exemple curl.exe

Sous Git Bash :

```bash
# 1. Connexion : récupérer le jeton
curl.exe -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'

# 2. Lecture filtrée
curl.exe -H "Accept: application/json" \
  "http://localhost:8000/api/posts?category=php&tag=laravel"

# 3. Création avec le jeton
curl.exe -X POST http://localhost:8000/api/posts \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_JETON" \
  -d '{"title":"Article API","slug":"article-api","excerpt":"Créé avec un jeton.","body":"Le contenu complet de cet article envoyé en JSON.","is_published":true}'

# 4. Révocation du jeton
curl.exe -X POST http://localhost:8000/api/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer VOTRE_JETON"
```

## Captures d'écran

### Session 11

![Barre de navigation d'un utilisateur connecté](screenshots/s11-connexion.png)

![Page 403 quand un auteur ouvre la modification de l'article d'un autre auteur](screenshots/s11-interdit.png)

### Session 12

![Page 403 « Réservé aux administrateurs. » sur /admin/tags](screenshots/s12-admin-interdit.png)

![Menu d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

Les réponses JSON de l'API sont illustrées dans la section « Exemple curl.exe ».

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

J'ai réutilisé `PostPolicy` au lieu d'écrire des conditions dans `Api\PostController`, parce que le site et l'API manipulent les mêmes articles et doivent appliquer exactement les mêmes règles. La Policy est le seul endroit où l'on décide qui peut modifier ou supprimer : si demain la règle change (un rôle éditeur, par exemple), elle change une fois et les deux portes en profitent. Concrètement, `UpdatePostRequest::authorize()` interroge la Policy, et `destroy()` appelle `Gate::authorize('delete', $post)` avant toute action. Le contrôleur reste mince : il reçoit des données déjà validées et déjà autorisées. Cet ordre garantit aussi qu'un client sans droit reçoit `403` avant de voir un message de validation (`422`), donc aucune information sur le contenu ne fuit.

### Pourquoi preventLazyLoading est activé

`Model::preventLazyLoading(! app()->isProduction())` transforme chaque chargement paresseux oublié en erreur visible pendant le développement et les tests. Sans cela, une relation `category` ou `tags` accédée dans une Resource déclenche silencieusement une requête SQL par article affiché : le N+1 classique, invisible sur une petite base et coûteux en production. Avec ce réglage, `PostController` doit écrire explicitement `with('user', 'category')`, et les listes de catégories ou de tags doivent utiliser `withCount`. Les Resources utilisent `whenLoaded`, ce qui n'expose une relation que si elle a réellement été chargée. En production, le garde-fou est désactivé pour qu'une relation manquante ne casse pas une page utilisateur ; c'est en développement qu'on corrige la cause.

### Pourquoi l'API utilise des jetons et non la session

Le groupe `api` de Laravel ne démarre ni session ni cookies : il n'y a donc nulle part où « rester connecté » d'une requête à l'autre. Chaque requête doit prouver son identité, et Sanctum le fait avec un jeton envoyé dans `Authorization: Bearer`. La connexion crée le jeton (`createToken`), la déconnexion révoque seulement le jeton courant (`currentAccessToken()->delete()`), ce qui laisse les autres appareils connectés. Le jeton n'est pas un cookie : il n'est jamais envoyé automatiquement par un navigateur, ce qui élimine les attaques CSRF propres au site. En contrepartie, c'est au client de le garder secret : un jeton lu par quelqu'un d'autre agit en votre nom jusqu'à sa révocation.
