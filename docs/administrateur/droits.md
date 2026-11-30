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
| **Affichage des infos sur les entités** | Lecture | *Info entité* dans le ticket : description et adresse du client, lien vers ses tickets, itinéraire. Grisé quand *Info entité* est coupé dans la [configuration](configuration.md). |

Le profil qui installe le plugin reçoit tous ces droits ; les autres profils n'en ont aucun tant que vous ne les
ouvrez pas.

## Droits conseillés

| Profil | Ce qu'il lui faut |
|---|---|
| Technicien | Temps de trajet (Lecture, Créer, Mettre à jour) ; Affichage des infos sur les entités |
| Hotline, accueil | Affichage des infos sur les entités |
| Responsable | Temps de trajet, avec Purger pour corriger les erreurs |

Les droits *Affichage du chronomètre* et *Ajout de demandeur* d'avant la 1.6.5 sont devenus ceux du plugin **Compléments**,
repris profil par profil.
