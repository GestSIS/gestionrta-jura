# Frontend GestionRTA Jura

SPA Vue 3 (`<script setup>`, pas de TypeScript) construite avec Vite 8 et Yarn 4. UI en français, Bootstrap 5, FontAwesome, tooltips via floating-vue.

## Commandes

Node n'est pas installé sur l'hôte : passer par le conteneur `rta-app` (voir [../AGENTS.md](../AGENTS.md)).

```bash
docker compose run --rm --no-deps rta-app yarn build     # vérifie que tous les SFC compilent
docker compose run --rm --no-deps rta-app yarn format    # prettier sur src/
docker compose run --rm --no-deps rta-app yarn lint      # eslint --fix
```

Il n'y a **pas de suite de tests** : vérifier au minimum avec `yarn build`.

## Architecture de `src/`

- `api/` — un service par ressource (`DemandeService`, `FichierService`, …). Tous passent par `http/Request.js`.
- `http/Request.js` — instances axios : `request.api()` (JSON, rejette l'AxiosError d'origine, redirige vers le login sur 401/419) et `request.apiFileDownload()` (téléchargements, rejette des erreurs **transformées**).
- `composables/` — état partagé, pas de store (ni Pinia ni Vuex) : `useAuth` (session), `useModal`, `useNotification` (awesome-notifications), etc.
- `components/base/` — composants enregistrés globalement dans `main.js` (`BaseCard`, `BaseCheckbox`, `BaseDropdown`, `BaseSelect`, `BaseTable`), comme les layouts `DefaultLayout`/`EmptyLayout`. Les utiliser avant d'en créer de nouveaux.
- `components/modals/` — ouvertes via `useModal().show({ component: 'ModalX', data, callback })` ; `close(payload)` résout la promesse côté appelant.
- `views/` + `router/` — router en hash history ; les routes réservées aux admins portent `meta: { admin: true }`, les routes publiques `meta: { public: true }`.

## Conventions

- **Auth** : cookies Sanctum (`withCredentials` + XSRF). Jamais de token en localStorage.
- **Erreurs API dans les formulaires** : `errors.value = err.response?.data?.errors ?? {}` (active les classes `is-invalid`), et notification générique via `useNotification().alert(...)` s'il n'y a pas d'erreurs de champ. Ne pas injecter le message backend dans une notification : awesome-notifications insère le texte en HTML sans échappement.
- `releases.json` — changelog affiché dans la page « À propos » ; à compléter à chaque release.
