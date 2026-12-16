---
label: Les demandes
icon: 📋
order: 80
---

# Les demandes

Depuis le tableau de bord, cliquez sur l'icône d'une organisation pour accéder à son détail. La page est divisée en deux sections, **Sapeurs** et **Agriculteurs**, chacune avec ses propres onglets.

Les flèches en haut à droite permettent de passer à l'organisation précédente ou suivante en restant sur le même onglet. L'ordre est le même que dans le tableau de bord.

---

## Section Sapeurs

### Onglet Modifications

Cet onglet affiche une comparaison entre la demande soumise par l'organisation et les données de référence actuellement en vigueur.

Les changements sont mis en évidence par un code couleur :

- <Badge type="tip" text="Sapeur ajouté" />
- <Badge type="danger" text="Sapeur supprimé" /> — la ligne est également barrée.
- <Badge type="warning" text="Champ modifié" />

![Exemple de l'onglet modifications avec le code couleur](../images/admin-demande-modifications.png)

Deux interrupteurs permettent d'ajuster l'affichage :

- **Afficher les modifications traitées** : affiche tous les sapeurs, y compris ceux déjà validés ou sans modification.
- **Afficher toutes les différences** : active une comparaison stricte. Par défaut, les simples différences de mise en forme des adresses et certaines exceptions de localité sont ignorées, et la fonction n'est pas comparée.

#### Valider un sapeur

Cliquez sur le bouton de validation en bout de ligne pour marquer un sapeur comme traité. Seuls les sapeurs ayant des modifications non encore validées affichent ce bouton.

#### Changer le statut de la demande

Le menu déroulant en haut de page permet de faire évoluer le statut de la demande :

| Statut                  | Description                                               |
| ----------------------- | --------------------------------------------------------- |
| **A traiter**           | La demande est soumise, en attente de prise en charge.    |
| **Traitement en cours** | La demande est en cours de traitement.                    |
| **Traitée**             | La demande a été entièrement traitée et saisie dans SAGA. |

::: info
Le nouveau statut est aussi appliqué aux anciennes demandes de l'organisation qui ne sont pas encore traitées.
:::

### Onglet Historique

Affiche toutes les demandes passées de l'organisation, avec les dates de soumission, de prise en charge et de traitement. Cliquez sur l'icône d'une demande pour la consulter.

### Onglet Document de commandement

Affiche le document de commandement des sapeurs de l'organisation, tel qu'il est enregistré dans les données de référence.

---

## Section Agriculteurs

### Onglet Modifications

Affiche les changements dans l'annuaire des agriculteurs de l'organisation par rapport aux données de référence. Les changements de nom, lieu-dit, capacité, contacts et priorité (ordre dans la commune) sont signalés.

- <Badge type="tip" text="Agriculteur ajouté" />
- <Badge type="danger" text="Agriculteur supprimé" /> — la ligne est également barrée.
- <Badge type="warning" text="Champ modifié" />
- <Badge type="warning" text="Priorité modifiée" />

L'interrupteur **Afficher uniquement les modifications à effectuer** permet de masquer les agriculteurs inchangés.

Cet onglet est en lecture seule. Une fois les modifications saisies, chargez une nouvelle [référence agriculteurs](/admin/dashboard/#reference-agriculteurs) pour que l'organisation repasse à l'état <Badge type="tip" text="Synchronisé" /> dans le tableau de bord.

### Onglet Document de commandement

Affiche l'annuaire des agriculteurs de l'organisation, tel qu'il est enregistré dans les données de référence.
