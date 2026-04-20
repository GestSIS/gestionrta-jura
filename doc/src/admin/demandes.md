---
label: Les demandes
icon: ":clipboard:"
order: 80
---

# Les demandes

Depuis le tableau de bord, cliquez sur l'icône d'une organisation pour accéder au détail de sa demande.

---

## Onglet Modifications

Cet onglet affiche une comparaison entre la demande soumise par l'organisation et les données de référence actuellement en vigueur.

Les changements sont mis en évidence par un code couleur :

- [!badge variant="success" text="Sapeur ajouté"]
- [!badge variant="danger" text="Sapeur supprimé"]
- [!badge variant="warning" text="Champ modifié"]

![Exemple de l'onglet modifications avec le code couleur](../images/admin-demande-modifications.png)

Le bouton **Afficher les modifications traitées** permet d'afficher ou masquer les changements déjà validés.

### Valider un sapeur

Cliquez sur le bouton de validation en bout de ligne pour marquer un sapeur comme traité. Seuls les sapeurs ayant des modifications non encore validées affichent ce bouton.

### Changer le statut de la demande

Le menu déroulant en haut de page permet de faire évoluer le statut de la demande :

| Statut                  | Description                                               |
| ----------------------- | --------------------------------------------------------- |
| **À traiter**           | La demande est soumise, en attente de prise en charge.    |
| **Traitement en cours** | La demande est en cours de traitement.                    |
| **Traitée**             | La demande a été entièrement traitée et saisie dans SAGA. |

---

## Onglet Historique

Affiche toutes les demandes passées de l'organisation, avec les dates de soumission, de prise en charge et de traitement. Cliquez sur l'icône d'une demande pour la consulter.

---

## Onglet Agriculteurs

Affiche les changements dans l'annuaire des agriculteurs de l'organisation par rapport aux données de référence. Les modifications de priorité (ordre dans la commune) sont également signalées.

- [!badge variant="success" text="Agriculteur ajouté"]
- [!badge variant="danger" text="Agriculteur supprimé"]
- [!badge variant="warning" text="Champ modifié"]
- [!badge variant="warning" text="Priorité modifiée"]

Cet onglet est en lecture seule.

---

## Onglet Référence

Affiche le document de commandement actuel de l'organisation, tel qu'il est enregistré dans les données de référence.
