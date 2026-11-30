---
title: Dépannage
parent: Guide administrateur
nav_order: 4
---

# Dépannage

## Où regarder

- `files/_log/php-errors.log` et `sql-errors.log` : les erreurs PHP et SQL de GLPI.
- La console du navigateur (F12) pour l'itinéraire : les appels à `api.openrouteservice.org` et leurs erreurs.

## « Clé OpenRouteService manquante »

![L'itinéraire sans clé](../images/itineraire_sans_cle.png)

Aucune clé n'est enregistrée dans la configuration du plugin. Voir *La clé OpenRouteService* dans la
[configuration](configuration.md). Avec une clé, une erreur de calcul vient le plus souvent d'un quota épuisé pour la
journée, d'une adresse d'entité incomplète, ou d'un pare-feu qui bloque `api.openrouteservice.org`.

## L'itinéraire ne part pas de la position du technicien

Le navigateur n'a pas fourni la position : refus de l'utilisateur, appareil sans localisation, ou page servie hors
HTTPS (les navigateurs ne donnent la position qu'en HTTPS). La fenêtre part alors de l'**adresse de l'entité
racine** (voir [Configuration](configuration.md)). Si celle-ci n'est pas renseignée, la fenêtre affiche *Point de
départ inconnu*.

## Info entité ou l'icône de carte n'apparaît pas

- Réglage coupé dans la [configuration](configuration.md), ou droit *Affichage des infos sur les entités* manquant.
- L'entité n'a ni commentaire ni adresse (*Info entité*), ou pas d'adresse (icône de carte).
- Ce n'est pas un ticket : *Info entité* n'existe pas sur les problèmes et les changements.

## Le champ Temps de trajet n'apparaît pas dans les tâches

Droit *Temps de trajet → Créer* manquant, ticket résolu ou clos, ou formulaire de suivi ou de solution (le champ n'est
proposé que dans les tâches).

## Le chronomètre ou le bouton « Ajouter » a disparu

Depuis la 1.6.5, RT ne les contient plus : ils sont dans le plugin **Compléments**, qui reprend leurs réglages et leurs droits.
Installez-le et activez-le.

## La configuration a été remise à zéro après une mise à jour

C'était le cas des versions antérieures à 1.6.4 (1.7.1 dans l'ancienne numérotation de GLPI 12), qui recréaient la table de
configuration. Ressaisissez les réglages une fois : les mises à jour suivantes les gardent.
