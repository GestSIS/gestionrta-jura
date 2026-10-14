---
label: Les demandes
icon: ":clipboard:"
order: 80
---

# Les demandes

Depuis le tableau de bord, cliquez sur l'icône d'une organisation pour accéder à son détail. La page est divisée en deux sections, **Sapeurs** et **Agriculteurs**, chacune avec ses propres onglets.

---

## Section Sapeurs

### Onglet Modifications

Cet onglet affiche une comparaison entre la demande soumise par l'organisation et les données de référence actuellement en vigueur.

Les changements sont mis en évidence par un code couleur :

- [!badge variant="success" text="Sapeur ajouté"]
- [!badge variant="danger" text="Sapeur supprimé"] — la ligne est également barrée.
- [!badge variant="warning" text="Champ modifié"]

![Exemple de l'onglet modifications avec le code couleur](../images/admin-demande-modifications.png)

Le bouton **Afficher les modifications traitées** permet d'afficher ou masquer les changements déjà validés.

#### Valider un sapeur

Cliquez sur le bouton de validation en bout de ligne pour marquer un sapeur comme traité. Seuls les sapeurs ayant des modifications non encore validées affichent ce bouton.

#### Changer le statut de la demande

Le menu déroulant en haut de page permet de faire évoluer le statut de la demande :

| Statut                  | Description                                               |
| ----------------------- | --------------------------------------------------------- |
| **A traiter**           | La demande est soumise, en attente de prise en charge.    |
| **Traitement en cours** | La demande est en cours de traitement.                    |
| **Traitée**             | La demande a été entièrement traitée et saisie dans SAGA. |

### Onglet Historique

Affiche toutes les demandes passées de l'organisation, avec les dates de soumission, de prise en charge et de traitement. Cliquez sur l'icône d'une demande pour la consulter.

### Onglet Document de commandement

Affiche le document de commandement des sapeurs de l'organisation, tel qu'il est enregistré dans les données de référence.

---

## Section Agriculteurs

### Onglet Modifications

Affiche les changements dans l'annuaire des agriculteurs de l'organisation par rapport aux données de référence. Les changements de nom, lieu-dit, capacité, contacts et priorité (ordre dans la commune) sont signalés.

- [!badge variant="success" text="Agriculteur ajouté"]
- [!badge variant="danger" text="Agriculteur supprimé"] — la ligne est également barrée.
- [!badge variant="warning" text="Champ modifié"]
- [!badge variant="warning" text="Priorité modifiée"]

L'interrupteur **Afficher uniquement les modifications à effectuer** permet de masquer les agriculteurs inchangés.

Cet onglet est en lecture seule. Une fois les modifications saisies, chargez une nouvelle [référence agriculteurs](dashboard.md#référence-agriculteurs) pour que l'organisation repasse à l'état [!badge variant="success" text="Synchronisé"] dans le tableau de bord.

### Onglet Document de commandement

Affiche l'annuaire des agriculteurs de l'organisation, tel qu'il est enregistré dans les données de référence.
