# 5:7 Festival de films

A small film festival site for Laval. Visitors look at the schedule, read the news and reserve a pass. Admins manage members, films and articles.

Site d'un festival de films fictif, à Laval, du 17 au 21 novembre 2027. Cinq genres, un par jour : comédie, drame, action, science-fiction, horreur. Le public consulte l'horaire et réserve un forfait. L'admin gère les membres, les films et les actualités.

## Démo

Le lien du site en ligne ira ici, une fois le service Render créé :

https://5-7-film-festival.onrender.com

Comptes de démo seulement. Le mot de passe est `password` pour les deux. Ce ne sont pas de vrais mots de passe, il ne faut pas les réutiliser ailleurs.

| Rôle | Courriel | Mot de passe |
| --- | --- | --- |
| Admin | admin@labest.test | password |
| Client | client@labest.test | password |

Sur Render, la base est un fichier SQLite dans le conteneur. Le disque d'un service gratuit est éphémère, donc à chaque redémarrage la base repart de zéro : les migrations passent, puis les seeders si aucun compte n'existe. Les films, la programmation et les deux comptes de démo reviennent. Un compte créé par un visiteur ne reste pas après un redémarrage.

J'ai pris SQLite plutôt qu'une Postgres gratuite, parce que la Postgres gratuite de Render expire au bout de 30 jours. Pour une démo qui se réinitialise, le fichier suffit.

## Ce que j'ai fait

J'ai fait le front-end et le back-end.

## Stack

- Laravel 11, PHP 8.3
- Blade, Tailwind, un composant Vue 3 pour filtrer l'horaire
- Vite
- SQLite
- Docker (nginx + PHP-FPM), prêt pour Render

## Lancer en local

Il faut PHP 8.3, Composer et Node 22.

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Le site est sur http://localhost:8000. Les mêmes comptes de démo sont créés par le seeder. On peut changer les courriels et les mots de passe avec `DEMO_ADMIN_EMAIL`, `DEMO_ADMIN_PASSWORD`, `DEMO_CLIENT_EMAIL` et `DEMO_CLIENT_PASSWORD` dans le `.env`. Le `.env` ne se commit pas.

## Lancer avec Docker

```bash
docker compose up --build
```

Le site est sur http://localhost:8000. Le conteneur écoute sur la variable `PORT` (8000 en local, le port que Render donne en production). Au démarrage il lance les migrations, puis les seeders si la base est vide.

## Mettre en ligne sur Render

Le fichier `render.yaml` décrit un service web gratuit qui construit le `Dockerfile`. `APP_KEY` est généré par Render, il n'est pas dans le dépôt. Après avoir connecté le repo, il reste à lancer le Blueprint depuis le dashboard. L'URL obtenue remplace le lien de la section Démo.

## Captures

![Accueil](docs/captures/accueil.jpg)

![Horaire filtré](docs/captures/horaire.jpg)

![Fiche d'un film](docs/captures/film.jpg)

![Connexion](docs/captures/connexion.jpg)

![Admin](docs/captures/admin.jpg)

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

GitHub Actions lance les tests, Pint et le build Vite.
