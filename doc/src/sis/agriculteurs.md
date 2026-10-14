---
label: Les agriculteurs
icon: ":tractor:"
order: 80
---

# Les agriculteurs

!!!warning
Ce module est disponible uniquement pour les **SIS et CRIS**. Les organisations de type SIS Entreprise n'y ont pas accès.
!!!

Le module agriculteurs permet la saisie de l'annuaire des agriculteurs pour les transports d'eau. Les agriculteurs sont organisés en **listes**, chaque liste regroupant une ou plusieurs communes. Pour chaque agriculteur, il est possible de saisir sa capacité de transport.

!!!
Contrairement aux [demandes](demandes.md), **il n'y a pas de soumission**. Chaque ajout ou modification est enregistré immédiatement et sera saisi par la Centrale RTA dans leur logiciel d'alarme.
!!!

Les données actuellement saisies par la Centrale RTA sont consultables dans le [document de commandement](document-commandement.md).

---

## Les listes

### Ajouter une liste

Dans le menu **[Agriculteurs](https://gestionrta-jura.ch/#/agriculteurs)**, cliquez sur [!button text="Ajouter une liste" size="s"], puis saisissez la ou les communes concernées. Le bouton **+** permet d'ajouter plusieurs communes à une même liste.

Les noms de communes sont automatiquement enregistrés en majuscules.

!!!warning
Une liste n'est enregistrée qu'une fois qu'elle contient **au moins un agriculteur**. Une liste vide disparaît si vous quittez ou rechargez la page.
!!!

### Modifier une liste

Cliquez sur le bouton de modification à côté du nom de la liste pour changer ses communes. Tous les agriculteurs de la liste sont mis à jour.

---

## Ajouter un agriculteur

Cliquez sur [!button text="Ajouter agriculteur" size="s"].

Renseignez les informations suivantes :

- **Agriculteur** : nom ou identifiant de l'agriculteur
- **Lieu-dit** : nom du lieu-dit ou de la localisation précise
- **Commune(s)** : liste dans laquelle placer l'agriculteur
- **Capacités** : volume(s) de transport en litres
- **Moyens de contact** : numéro(s) de téléphone avec leur type (Mobile, Privé, Professionnel)

Le nouvel agriculteur est placé en dernière position de la liste.

!!!warning
Chaque agriculteur doit avoir **au moins une capacité** et **au moins un moyen de contact**.
!!!

---

## Modifier un agriculteur

À droite de chaque entrée, cliquez sur le bouton de modification pour mettre à jour les informations.

Si vous changez la **liste** (commune), l'agriculteur est automatiquement déplacé en dernière position de la nouvelle liste et l'ordre des deux listes est recalculé.

---

## Changer l'ordre des agriculteurs

L'ordre des agriculteurs dans une liste définit leur **priorité** (colonne Priorité). Utilisez les flèches à droite de chaque entrée pour monter ou descendre un agriculteur dans la liste.

---

## Supprimer un agriculteur

À droite de chaque entrée, cliquez sur le bouton de suppression pour retirer l'agriculteur de l'annuaire.
