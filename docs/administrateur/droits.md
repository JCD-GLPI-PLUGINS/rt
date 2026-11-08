---
title: Droits par profil
parent: Guide administrateur
nav_order: 2
---

# Droits par profil

**Où :** **Administration → Profils**, choisissez un profil, onglet du plugin.

![Les droits du plugin dans un profil](../images/admin_droits.png)

| Droit | Niveaux | Ce qu'il ouvre |
|---|---|---|
| **Temps de trajet** | Lecture | L'onglet *Temps de trajet* du ticket et le récapitulatif *Temps passé (tâches / trajets)*. |
| | Créer | Le champ *Temps de trajet* dans le formulaire des tâches. |
| | Mettre à jour | Changer un temps de trajet (tâche modifiée, action *Mettre à jour* de l'onglet). |
| | Purger | Supprimer un temps de trajet (action *Supprimer définitivement*). |
| **Affichage des infos sur les entités** | Lecture | *Info entité* dans le ticket : description et adresse du client, lien vers ses tickets, itinéraire. |
| **Affichage du chronomètre** | Lecture | Le chronomètre en haut des pages. |
| **Ajout de demandeur** | Créer | Le bouton *Ajouter* du champ *Demandeur* d'un ticket. Il faut aussi le droit de modifier les tickets. |

Le profil qui installe le plugin reçoit tous ces droits ; les autres profils n'en ont aucun tant que vous ne les
ouvrez pas.

## Droits conseillés

| Profil | Ce qu'il lui faut |
|---|---|
| Technicien | Temps de trajet (Lecture, Créer, Mettre à jour) ; Affichage des infos sur les entités ; chronomètre selon vos usages |
| Hotline, accueil | Affichage des infos sur les entités ; Ajout de demandeur |
| Responsable | Temps de trajet, avec Purger pour corriger les erreurs |

{: .warning }
> **Ajout de demandeur** crée de vrais comptes GLPI, avec le profil par défaut, et peut en envoyer les identifiants
> par mail. Réservez-le aux personnes qui ouvrent des tickets pour des clients.
