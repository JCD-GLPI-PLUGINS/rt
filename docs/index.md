---
title: Accueil
nav_order: 1
permalink: /
---

# Temps de trajet

RT (*Route Time*) est un plugin pour GLPI qui ajoute au ticket ce qui entoure une intervention sur place : le **temps
de trajet** de chaque tâche, les **coordonnées du client** avec son **itinéraire**, le **récapitulatif** du temps
passé, un **chronomètre**, et un bouton pour **créer un demandeur** sans quitter le ticket.

![L'onglet Temps de trajet d'un ticket](images/onglet.png)

## Par où commencer ?

| Vous êtes… | Lisez | Ce que vous y trouverez |
|---|---|---|
| **Utilisateur** : technicien, hotline, accueil | [Guide utilisateur](utilisateur/index.md) | Saisir un trajet, ouvrir l'itinéraire, créer un demandeur, pas à pas |
| **Administrateur** : vous installez et réglez le plugin | [Guide administrateur](administrateur/index.md) | Installation, droits, chronomètre, clé OpenRouteService, mail des identifiants |
| **Développeur** : vous reprenez le code | [Documentation développeur](developpeur/index.md) | Architecture, crochets GLPI, données, tests, différences GLPI 11 / 12 |

## Le temps d'une intervention, en une image

```mermaid
flowchart LR
    A["Tâche du ticket<br/>(durée du travail)"] --> C["Récapitulatif<br/>du ticket"]
    B["Temps de trajet<br/>saisi avec la tâche"] --> C
    B --> D["Onglet Temps de trajet<br/>(par tâche, totaux)"]
    B --> E["Rapport d'intervention<br/>(plugin RP)"]
```

Le temps de trajet est saisi **avec la tâche**, dans le même formulaire. Il est compté à part du temps de travail :
le ticket affiche les deux. Avec le plugin **RP**, il peut figurer sur le rapport d'intervention remis au client.

## Versions

| GLPI | Version du plugin | Branche |
|---|---|---|
| GLPI 11.0.x | 1.6.4 | `GLPI_11` |
| GLPI 12.0.x | 1.7.1 | `GLPI_12` |

Les écrans sont les mêmes dans les deux versions. Les captures de cette documentation viennent d'une instance de
test : **toutes les données sont fictives** (clients, tickets, adresses, personnes).
