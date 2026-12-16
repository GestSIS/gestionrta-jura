# GestionRTA Jura

Application de gestion RTA (registre des sapeurs-pompiers et agriculteurs) pour le canton du Jura.

## Structure du monorepo

| Dossier     | Contenu                                            | Instructions dédiées                 |
| ----------- | -------------------------------------------------- | ------------------------------------ |
| `backend/`  | API Laravel 13 (PHP 8.5, Sanctum, Fortify, Pest 4) | [backend/AGENTS.md](backend/AGENTS.md) |
| `frontend/` | SPA Vue 3 + Vite (pnpm 12)                          | [frontend/AGENTS.md](frontend/AGENTS.md) |
| `doc/`      | Documentation VitePress (pnpm 12)                  | [doc/README.md](doc/README.md)       |

## Environnement de développement : Docker Compose

Ni PHP ni Node ne sont installés sur l'hôte : **toutes les commandes passent par les conteneurs** définis dans `docker-compose.yaml`.

| Service   | Rôle                              | Port | Notes                                          |
| --------- | --------------------------------- | ---- | ---------------------------------------------- |
| `rta-api` | Laravel (`php artisan serve`)     | 9091 | Copie `.env.docker` → `.env` au démarrage      |
| `rta-app` | Vite dev server (`pnpm dev`)      | 9090 | `pnpm install` au démarrage                    |
| `rta-db`  | MySQL 8.4 (base `rta`)            | —    | Non exposé sur l'hôte                          |
| `rta-doc` | VitePress (`pnpm dev`)            | 9092 | `pnpm install` au démarrage                    |

Le réseau externe `gestsis` doit exister (`docker network create gestsis`) — il relie l'application aux conteneurs GestSIS.

Le volume externe `pnpm-store` doit aussi exister (`docker volume create pnpm-store`, déjà fait par `make init` de GestSIS_dev_docker) — c'est le store pnpm partagé avec les projets GestSIS.

Commandes usuelles :

```bash
docker compose up -d                                            # démarrer la stack
docker compose exec rta-api php artisan test --compact          # tests backend
docker compose exec rta-api ./vendor/bin/pint --dirty --format agent
docker compose run --rm --no-deps rta-app pnpm build            # build frontend
docker compose run --rm --no-deps rta-doc pnpm build            # build documentation
```

Identifiants de dev local, URLs et setup complet : voir [README.md](README.md).
