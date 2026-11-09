---
title: Configuration du plugin
parent: Guide administrateur
nav_order: 3
---

# Configuration du plugin

**Où :** **Configuration → Plugins**, cliquez sur **Route Time** ; ou **Configuration → Générale**, onglet du
plugin. Sur GLPI 12, la page est en *zone sensible* : GLPI redemande votre mot de passe.

![La configuration du plugin](../images/admin_config.png)

## Chronomètre

| Réglage | Effet |
|---|---|
| **Affichage du chronomètre dans le ticket** | Affiche le chronomètre en haut des pages, pour les profils qui ont le droit *Affichage du chronomètre*. |
| **Activation automatique du chronomètre à l'ouverture du ticket** | Le chronomètre démarre tout seul ; sinon il attend un clic sur ▶. |
| **Possibilité de mettre sur Play/Pause et remettre à zéro le chronomètre** | Affiche les boutons ▶ et ⟳. |
| **Couleur du texte du chronomètre**, **Couleur de fond du chronomètre** | Couleurs du badge. |
| **Couleur des boutons Play/Pause** | Blanc (par défaut) ou noir. |

## Temps de trajet

| Réglage | Effet |
|---|---|
| **Affichage du récapitulatif des durées dans le ticket.** | La section *Temps passé (tâches / trajets)* du panneau de droite. |
| **Affichage de l'onglet temps de trajet dans le ticket.** | L'onglet *Temps de trajet*. |
| **Clé API OpenRouteService (itinéraires).** | La clé du service qui calcule les itinéraires (voir ci-dessous). |

## Configuration mail

| Réglage | Effet |
|---|---|
| **Gabarit** | Le modèle du mail envoyé au nouveau demandeur : **RT Ajout Demandeur** par défaut. Balises : `##id.user##` (identifiant), `##user.password##` (mot de passe), `##user.lastname##`, `##user.firstname##`. |
| **Autorisation d'envoyer les informations d'identification par mail lors de la création d'un demandeur.** | Affiche la case *Envoyer l'identifiant et le mot de passe par mail* dans la fenêtre *Ajout d'un demandeur*. |

Le mail part aussitôt, par la file d'attente des notifications de GLPI : en cas d'échec, GLPI le renvoie (réglages de
nombre d'essais et de délai des courriels), et il est visible dans **Administration → File d'attente des
notifications**.

{: .warning }
> Le mail contient le **mot de passe en clair** du nouveau compte. Gardez le gabarit court et invitez le demandeur à
> changer son mot de passe à la première connexion.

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
