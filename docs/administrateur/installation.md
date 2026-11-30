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
| Version du plugin | 1.6.6 | 1.6.6 |
| PHP | 8.2 ou plus | 8.3 ou plus |
| Facultatif | Clé **OpenRouteService** (itinéraires) ; plugin **RP** (temps de trajet sur les rapports) | idem |

Les deux séries ne sont pas interchangeables : une version pour GLPI 11 ne s'installe pas sur GLPI 12, et
inversement.

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   releases du dépôt.
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `rt`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **Route Time**.

L'installation crée les tables du plugin (voir [Données](../developpeur/donnees.md)) et tous les droits du plugin pour le
profil qui installe. Ouvrez ensuite les droits aux autres profils (voir [Droits](droits.md)).

## Mettre à jour

1. Remplacez le dossier `plugins/rt` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin, puis **Activer**.

### Depuis une version d'avant la 1.6.5

1. **Avant** : renseignez l'adresse de l'**entité racine** (Administration → Entités), point de départ par défaut des
   itinéraires.
2. Installez et activez **Compléments 1.1.0** : il reprend les réglages et les droits du chronomètre et du bouton **Ajouter**
   un demandeur.
3. Remplacez le dossier `plugins/rt`, **Mettre à jour**, **Activer** : RT retire alors ces anciens réglages et droits.

Dans l'autre ordre, rien n'est perdu : RT garde les anciens réglages tant que Compléments n'est pas installé, mais le
bouton et le chronomètre n'apparaissent pas entre-temps.

Le gabarit de notification **RT Ajout Demandeur** ne sert plus ; il reste en place jusqu'à la désinstallation de RT, ou
jusqu'à ce que vous le supprimiez.

En ligne de commande : `php bin/console plugin:install rt --force` (en tant qu'utilisateur du serveur web).

La mise à jour garde vos réglages (affichage, clé OpenRouteService) et les temps de trajet saisis. Les versions antérieures à 1.6.4 (1.7.1 dans l'ancienne numérotation de GLPI 12) remettaient la
configuration à zéro à chaque mise à jour ; vérifiez-la une fois après être passé à ces versions.

## Désinstaller

**Configuration → Plugins → Désinstaller** supprime tout ce que le plugin a créé : ses tables (réglages et temps de
trajet saisis), ses droits dans tous les profils, et le gabarit **RT Ajout Demandeur** des versions d'avant la 1.6.5.
