---
title: Installation et mise à jour
parent: Guide administrateur
nav_order: 1
---

# Installation et mise à jour

## Prérequis

| Composant | GLPI 11 (branche `GLPI_11`) | GLPI 12 (branche `GLPI_12`) |
|---|---|---|
| GLPI | 11.0.x | 12.0.x |
| Version du plugin | 1.6.x | 1.7.x |
| PHP | 8.2 ou plus | 8.3 ou plus |
| Facultatif | Clé **OpenRouteService** (itinéraires) ; plugin **RP** (temps de trajet sur les rapports) | idem |

Les deux séries ne sont pas interchangeables : une version pour GLPI 11 ne s'installe pas sur GLPI 12, et
inversement.

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   [releases du dépôt](https://github.com/GLPI-JCD/rt/releases).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `rt`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **Route Time**.

L'installation crée les tables du plugin (voir [Données](../developpeur/donnees.md)), le gabarit de notification
**RT Ajout Demandeur** (mail des identifiants d'un nouveau demandeur) et tous les droits du plugin pour le profil qui
installe. Ouvrez ensuite les droits aux autres profils (voir [Droits](droits.md)).

## Mettre à jour

1. Remplacez le dossier `plugins/rt` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin.

En ligne de commande : `php bin/console plugin:install rt --force` (en tant qu'utilisateur du serveur web).

La mise à jour garde vos réglages (chronomètre, clé OpenRouteService, gabarit) et les temps de trajet saisis : seules
les colonnes manquantes sont ajoutées. Les versions antérieures à 1.6.4 (GLPI 11) et 1.7.1 (GLPI 12) remettaient la
configuration à zéro à chaque mise à jour ; vérifiez-la une fois après être passé à ces versions.

## Désinstaller

**Configuration → Plugins → Désinstaller** supprime les tables du plugin : réglages et temps de trajet saisis. Le
gabarit **RT Ajout Demandeur** et les lignes de droits du plugin restent dans GLPI, sans effet ; supprimez le gabarit à
la main dans **Configuration → Notifications → Gabarits de notification** si vous n'en voulez plus.
