import { defineConfig } from 'vitepress';
import { sidebar } from './sidebar.js';

export default defineConfig({
  lang: 'fr-CH',
  title: 'GestionRTA-Jura',
  description: 'Documentation officielle de GestionRTA-Jura',
  srcDir: 'src',
  // Décrivent les groupes du menu (voir sidebar.js), sans page associée
  srcExclude: ['*/index.md'],

  // URL en dossier (/admin/dashboard/), identiques à celles de l'ancienne documentation.
  // Les liens entre pages doivent donc être absolus : /admin/dashboard/
  rewrites: (id) => id.replace(/(?<!(?:^|\/)index)\.md$/, '/index.md'),

  sitemap: { hostname: 'https://doc.gestionrta-jura.ch' },

  markdown: {
    container: {
      infoLabel: 'Information',
      tipLabel: 'Conseil',
      warningLabel: 'Attention',
      dangerLabel: 'Danger',
    },
  },

  themeConfig: {
    nav: [{ text: 'Accès à GestionRTA-Jura', link: 'https://gestionrta-jura.ch' }],
    sidebar: sidebar(new URL('../src/', import.meta.url)),
    outline: { level: [2, 3], label: 'Sur cette page' },
    footer: { copyright: `© Copyright ${new Date().getFullYear()}. All rights reserved.` },

    docFooter: { prev: 'Page précédente', next: 'Page suivante' },
    darkModeSwitchLabel: 'Apparence',
    lightModeSwitchTitle: 'Passer au thème clair',
    darkModeSwitchTitle: 'Passer au thème sombre',
    sidebarMenuLabel: 'Menu',
    returnToTopLabel: 'Retour en haut',
    skipToContentLabel: 'Aller au contenu',
    notFound: {
      title: 'PAGE INTROUVABLE',
      quote: "Cette page n'existe pas ou a été déplacée.",
      linkLabel: "Retour à l'accueil",
      linkText: "Retour à l'accueil",
    },
    search: {
      provider: 'local',
      options: {
        translations: {
          button: { buttonText: 'Rechercher', buttonAriaLabel: 'Rechercher' },
          modal: {
            displayDetails: 'Afficher les détails',
            resetButtonTitle: 'Effacer la recherche',
            backButtonTitle: 'Fermer la recherche',
            noResultsText: 'Aucun résultat pour',
            footer: {
              selectText: 'sélectionner',
              navigateText: 'naviguer',
              closeText: 'fermer',
            },
          },
        },
      },
    },
  },
});
