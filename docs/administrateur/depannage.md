---
title: Dépannage
parent: Guide administrateur
nav_order: 4
---

# Dépannage

## Où regarder

- `files/_log/php-errors.log` et `sql-errors.log` : les erreurs PHP et SQL de GLPI.
- **Administration → File d'attente des notifications** : les mails d'identifiants en attente ou en échec.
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

## Le champ Temps de trajet n'apparaît pas dans les tâches

Droit *Temps de trajet → Créer* manquant, ticket résolu ou clos, ou formulaire de suivi ou de solution (le champ n'est
proposé que dans les tâches).

## La configuration a été remise à zéro après une mise à jour

C'était le cas des versions antérieures à 1.6.4 (1.7.1 dans l'ancienne numérotation de GLPI 12), qui recréaient la table de
configuration. Ressaisissez les réglages une fois : les mises à jour suivantes les gardent.

## La création d'un demandeur échoue

Le message affiché donne la raison :

| Message | Cause |
|---|---|
| *Les champs obligatoires ne peuvent pas être vides* | Nom, prénom ou courriel manquant. |
| *Format du mail incorrect* | Courriel mal écrit. |
| *Droits insuffisants* | Droit *Ajout de demandeur* ou droit de modifier les tickets manquant. |
| *Accès refusé à cette entité* | L'entité choisie n'est pas dans le périmètre de l'utilisateur. |
| *aucun gabarit rattaché dans la configuration* | Le compte est créé, mais le mail n'est pas parti : choisissez un gabarit. |

Le compte `prénom.nom` existe peut-être déjà : cherchez-le dans **Administration → Utilisateurs**.

{: .note }
> Depuis la republication du 08/11/2026, la page de création n'accepte que des envois de la fenêtre (méthode POST).
> Un ancien favori ou un lien qui l'appelait directement reçoit *Méthode non autorisée* : c'est voulu.
