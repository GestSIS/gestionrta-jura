---
label: Tableau de bord
icon: ":bar_chart:"
order: 90
---

# Tableau de bord

Le tableau de bord est la page d'accueil de l'interface admin. Il est accessible depuis le menu **[Tableau de bord](https://gestionrta-jura.ch/#/dashboard)**.

![Vue du tableau de bord](../images/admin-dashboard.png)

---

## Liste des organisations

Le tableau liste toutes les organisations avec leur dernière demande soumise et son statut. Les lignes sont colorées selon l'état de la demande :

- [!badge variant="danger" text="À traiter"] — une demande est soumise et en attente de prise en charge.
- [!badge variant="warning" text="Traitement en cours"] — une demande est en cours de traitement.
- Aucune couleur — aucune demande en attente, ou demande déjà traitée.

Les organisations sont triées par date de soumission, les plus récentes en premier.

Cliquez sur l'icône en bout de ligne pour accéder au détail de la demande de l'organisation.

---

## Référence RTA

Ce panneau permet de mettre à jour les données de référence des sapeurs utilisées pour la comparaison dans l'[onglet Modifications](demandes.md).

La date du dernier chargement est affichée. Pour mettre à jour la référence, sélectionnez un fichier CSV puis cliquez sur [!button text="Charger" size="s"].

!!!warning
Le chargement **remplace intégralement** les données de référence existantes.
!!!

---

## Référence Agriculteurs

Ce panneau fonctionne de la même façon que la Référence RTA, mais pour les données de l'annuaire des agriculteurs.

Sélectionnez un fichier CSV puis cliquez sur [!button text="Charger" size="s"] pour mettre à jour la référence.

!!!warning
Le chargement **remplace intégralement** les données de référence agriculteurs existantes.
!!!
