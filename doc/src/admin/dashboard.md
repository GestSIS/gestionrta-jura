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

Le tableau liste toutes les organisations avec l'état de leurs sapeurs et de leur annuaire d'agriculteurs.

### Colonne Demande

Affiche le statut de la dernière demande de l'organisation, ainsi que sa date de soumission :

- [!badge variant="primary" text="En attente"] — l'organisation n'a encore soumis aucune demande.
- [!badge variant="danger" text="A traiter"] — une demande est soumise et en attente de prise en charge.
- [!badge variant="warning" text="Traitement en cours"] — une demande est en cours de traitement.
- [!badge variant="success" text="Traitée"] — la dernière demande a été entièrement traitée.

### Colonne Agriculteur

Affiche l'état de l'annuaire des agriculteurs de l'organisation par rapport aux données de référence, ainsi que la date de la dernière modification :

- [!badge variant="primary" text="Sans liste"] — l'organisation n'a saisi aucun agriculteur.
- [!badge variant="danger" text="A traiter"] — l'annuaire contient des modifications qui ne figurent pas encore dans la référence.
- [!badge variant="success" text="Synchronisé"] — l'annuaire correspond à la référence.

Les organisations sont triées par date d'activité, les plus récentes en premier : la date retenue est la plus récente entre la soumission de la dernière demande et la dernière modification des agriculteurs.

Cliquez sur l'icône en bout de ligne pour accéder au [détail de l'organisation](demandes.md).

---

## Référence RTA

Ce panneau permet de mettre à jour les données de référence des sapeurs utilisées pour la comparaison dans l'[onglet Modifications](demandes.md#onglet-modifications).

La date du dernier chargement est affichée. Pour mettre à jour la référence, sélectionnez un fichier CSV puis cliquez sur [!button text="Charger" size="s"].

!!!warning
Le chargement **remplace intégralement** les données de référence existantes.
!!!

---

## Référence Agriculteurs

Ce panneau fonctionne de la même façon que la Référence RTA, mais pour les données de l'annuaire des agriculteurs. Ces données servent à la comparaison dans la [section Agriculteurs](demandes.md#section-agriculteurs) et au calcul de la colonne Agriculteur du tableau de bord.

Sélectionnez un fichier CSV puis cliquez sur [!button text="Charger" size="s"] pour mettre à jour la référence.

!!!warning
Le chargement **remplace intégralement** les données de référence agriculteurs existantes.
!!!
