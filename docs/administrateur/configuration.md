---
title: Configuration du plugin
parent: Guide administrateur
nav_order: 3
---

# Configuration du plugin

**Où :** **Configuration → Plugins**, cliquez sur **Route Time** ; ou **Configuration → Générale**, onglet du
plugin. Sur GLPI 12, la page est en *zone sensible* : GLPI redemande votre mot de passe.

Les options sont réparties entre les cartes **Temps de trajet** et **Info entité**. Cliquez sur **Sauvegarder** en bas à droite. Une clé OpenRouteService déjà enregistrée est masquée.

![La configuration du plugin](../images/admin_config.png)

## Temps de trajet

| Réglage | Effet |
|---|---|
| **Affichage du récapitulatif des durées dans le ticket.** | La section *Temps passé (tâches / trajets)* du panneau de droite. |
| **Affichage de l'onglet temps de trajet dans le ticket.** | L'onglet *Temps de trajet*. |

## Info entité

| Réglage | Effet |
|---|---|
| **Afficher Info entité dans le ticket** | L'adresse du client et le lien vers ses tickets, pour les profils qui ont le droit *Affichage des infos sur les entités*. Coupé, la ligne disparaît de tous les tickets et le droit est grisé dans les profils (il est gardé). |
| **Afficher l'itinéraire** | L'icône de carte à côté de l'adresse. Coupé, l'adresse reste. Sans effet quand *Info entité* est coupé, ou sur une entité sans adresse. |
| **Clé API OpenRouteService (itinéraires).** | La clé du service qui calcule les itinéraires (voir ci-dessous). |

Un réglage sans effet est grisé ; sa valeur est gardée.

## La clé OpenRouteService

L'itinéraire (icône de carte d'*Info entité*) est calculé par [OpenRouteService](https://openrouteservice.org), un
service en ligne gratuit dans la limite d'un quota quotidien. Créez un compte sur son site, générez une clé (*API
key*), puis collez-la dans le réglage **Clé API OpenRouteService**.

Le navigateur de l'utilisateur appelle directement `api.openrouteservice.org` : l'adresse du client y est envoyée pour
le calcul, ainsi que la position de l'utilisateur s'il l'autorise. Sans clé, la fenêtre affiche *Clé OpenRouteService
manquante* et ne calcule rien.

## L'adresse des clients

*Info entité* et l'itinéraire lisent la fiche de l'entité du ticket (**Administration → Entités**) : son
**commentaire** (affiché comme description) et son **adresse**, **code postal**, **ville** et **pays**. Une entité
sans adresse n'a pas d'itinéraire.

## Le point de départ par défaut

L'itinéraire part de la **position de l'appareil** quand le navigateur la donne. Sinon, il part de l'adresse de
l'**entité racine** : **Administration → Entités → Entité racine → Adresse** (adresse, code postal, ville, pays).
Renseignez-y l'adresse de votre agence. Si vous saisissez aussi sa **latitude** et sa **longitude**, elles sont
utilisées telles quelles ; sinon l'adresse est géocodée par OpenRouteService, comme celle du client.
