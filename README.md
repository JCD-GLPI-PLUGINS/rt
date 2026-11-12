# Temps de trajet (RT)

[![Documentation](https://img.shields.io/badge/documentation-en%20ligne-1f6feb?style=for-the-badge)](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/index.md) ![GLPI](https://img.shields.io/badge/GLPI-10%20%7C%2011%20%7C%2012-0e8a16) ![Licence](https://img.shields.io/badge/licence-GPL%20v3-6e7781)

> 📖 **Documentation complète : [lire la documentation](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/index.md)**
>
> Guide utilisateur pas à pas, guide administrateur et documentation développeur, avec des captures.

RT (*Route Time*) est un plugin pour GLPI qui ajoute au ticket ce qui entoure une intervention sur place : le **temps de trajet** de chaque tâche, les **coordonnées du client** avec son **itinéraire**, le **récapitulatif** du temps passé, un **chronomètre**, et un bouton pour **créer un demandeur** sans quitter le ticket.

![L'onglet Temps de trajet d'un ticket](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/images/onglet.png)

## Ce que fait le plugin

- **Temps de trajet** : saisi avec chaque tâche, compté à part du temps de travail, totalisé dans le ticket.
- **Info entité** : description et adresse du client dans le ticket, lien vers ses autres tickets.
- **Itinéraire** : calculé avec OpenRouteService depuis la position du technicien, puis Google Maps, Waze ou Plans.
- **Chronomètre** : le temps passé sur le ticket, d'un coup d'œil.
- **Créer un demandeur** depuis le ticket, avec envoi de ses identifiants par mail.
- **Rapports** : avec le plugin RP, le temps de trajet figure sur le rapport d'intervention.

## Versions

| GLPI | Branche | Version du plugin | Téléchargement |
|---|---|---|---|
| 12.0.x | [`GLPI_12`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_12) | 1.7.1 | pas encore publiée |
| 11.0 à 11.2 | [`GLPI_11`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11) | 1.6.4 | [rt-GLPI_11-1.6.4](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/releases/tag/rt-GLPI_11-1.6.4) |
| 10.0 à 10.2 | [`GLPI_10`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_10) | 1.5.5 (figée) | [rt-1.5.5](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/releases/tag/rt-1.5.5) |

Prenez la version qui correspond à votre GLPI : une version prévue pour une série de GLPI ne s'installe pas sur une autre.
La version pour GLPI 10 est figée : elle ne reçoit plus de correctifs. Seules les versions pour GLPI 11 et GLPI 12 évoluent.

## Prérequis

- GLPI : la série indiquée dans le tableau des versions, avec la version de PHP qu'elle demande.
- Facultatif : une clé **OpenRouteService** (gratuite) pour les itinéraires ; le plugin **RP** pour imprimer le temps de trajet sur les rapports.

## Installation

1. Téléchargez l'archive de la version qui correspond à votre GLPI (tableau ci-dessus).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `rt`.
3. Dans GLPI, ouvrez **Configuration > Plugins**, cliquez sur **Installer**, puis sur **Activer**.

Pour une mise à jour, les droits et les réglages, suivez le [guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/administrateur/index.md).

## Documentation

- [Guide utilisateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/utilisateur/index.md) : saisir un temps de trajet, ouvrir l'itinéraire, chronomètre, créer un demandeur
- [Guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/administrateur/index.md) : installation, droits, chronomètre, clé OpenRouteService, mail des identifiants, dépannage
- [Documentation développeur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rt/src/branch/GLPI_11/docs/developpeur/index.md) : architecture, crochets GLPI, données, tests, différences entre GLPI 11 et GLPI 12

## Licence

Distribué sous licence GNU GPL v3. © JCD Groupe — Joris Reinert. Le texte complet est dans le fichier [LICENSE.md](LICENSE.md).
