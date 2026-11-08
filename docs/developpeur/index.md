---
title: Documentation développeur
nav_order: 4
has_children: true
permalink: /developpeur/
---

# Documentation développeur

Pour qui reprend le code du plugin. Clé technique : `rt` (dossier, tables, droits) ; nom affiché : « Route Time » ;
onglet du ticket : « Temps de trajet ».

| Page | Contenu |
|---|---|
| [Architecture](architecture.md) | Fichiers, classes, crochets GLPI, flux (schémas) |
| [Données](donnees.md) | Tables, configuration, droits |
| [Tests et CI](tests.md) | Ce que vérifie la CI, le test des règles, publier une version |

## En bref

- Un **temps de trajet** est une ligne de `glpi_plugin_rt_tickets`, rattachée à **une** tâche (`tasks_id` unique), en
  minutes. Il est saisi dans le formulaire de la tâche (crochet `post_item_form`) et enregistré par les crochets
  `item_add` et `pre_item_update` de `TicketTask`.
- Le **panneau du ticket** (*Info entité*, *Temps passé*) et le **chronomètre** sont injectés à l'affichage du
  formulaire (`pre_show_item`, `post_item_form`, `pre_item_form`).
- L'**itinéraire** est calculé dans le navigateur (Leaflet + API OpenRouteService) ; le serveur ne fournit que la clé
  et la destination.
- La **création de demandeur** (`front/traitement.php`) crée un `User`, son courriel et son entité, et peut envoyer
  les identifiants par la file des notifications (`PluginRtMailqueue`).

## Deux branches, deux versions de GLPI

| Branche | GLPI | Version | Particularités |
|---|---|---|---|
| `GLPI_11` | 11.0.x | 1.6.x | Branche par défaut ; ce site est publié depuis son dossier `docs/`. Jeton CSRF ajouté par GLPI aux appels jQuery (`X-Glpi-Csrf-Token`). |
| `GLPI_12` | 12.0.x | 1.7.x | Propriétés typées ; pas de jeton CSRF (contrôle `Sec-Fetch-Site` / `Origin`) ; `Plugin::getWebDir()`, `Toolbox::addslashes_deep()`, `Html::display*Error()` remplacés ; pas d'`include` de `inc/includes.php`. |

Toute correction se fait sur les **deux** branches.
