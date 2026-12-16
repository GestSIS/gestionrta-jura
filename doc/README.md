# Documentation GestionRTA-Jura

Documentation officielle de GestionRTA-Jura, générée avec [VitePress](https://vitepress.dev).

- `src/` : pages Markdown et images
- `.vitepress/` : configuration, menu et styles

## Ajouter une page

Le menu est construit à partir de l'en-tête de chaque page. `order` le plus élevé apparaît en premier. Redémarrer `rta-doc` après une modification de l'en-tête.

```md
---
label: Les demandes
icon: 📋
order: 80
---
```

Chaque dossier forme un groupe du menu. Son `index.md` ne contient que l'en-tête (`label`, `order`) et ne génère pas de page.

## Conventions

- **Liens entre pages** : absolus et terminés par `/`, par exemple `[demandes](/admin/demandes/)`. Les ancres s'écrivent sans accent : `/admin/dashboard/#reference-agriculteurs`.
- **Boutons de l'application** : `<kbd>Ajouter</kbd>`
- **Statuts** : `<Badge type="info|tip|warning|danger" text="Traitée" />`
- **Encadrés** : `::: info`, `::: warning` ou `::: danger`, fermés par `:::`
