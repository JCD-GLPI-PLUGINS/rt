---
title: Données
parent: Documentation développeur
nav_order: 2
---

# Données

## Tables

| Table | Contenu |
|---|---|
| `glpi_plugin_rt_tickets` | Un temps de trajet : `tasks_id` (unique), `tickets_id`, `entities_id`, `date_creation`, `routetime` (minutes), `users_id`. |
| `glpi_plugin_rt_configs` | La configuration, une ligne : `showtime`, `fromonglettrajet`, `showinfo`, `showroute`, `ORS_API_KEY`. |

Une ligne part avec sa tâche (ou son ticket) supprimée définitivement. Les lignes orphelines d'avant la 1.6.6 sont
laissées en place.

Le champ du formulaire de tâche (`routetime_quantity`) est en **secondes** ; la table stocke des **minutes**. Les
totaux du ticket additionnent `glpi_tickettasks.actiontime` (secondes) et `routetime` (minutes).

Les colonnes d'avant la 1.6.5 (`showtimer`, `showactivatetimer`, `showPlayPauseButton`, `showColorTimer`,
`showBackgroundTimer`, `showcolorbutton`, `gabarit`, `mail`) et les droits `plugin_rt_add` et `plugin_rt_chrono` sont retirés
à la mise à jour **une fois que Compléments les a repris** (contexte `plugin:complements` présent dans la configuration) ;
sinon ils l'attendent.

La désinstallation supprime les deux tables, les droits et le gabarit de notification **RT Ajout Demandeur** des versions
d'avant la 1.6.5 (commentaire *Created by the plugin RT*).

## Droits

| Droit (`glpi_profilerights.name`) | Niveaux utilisés |
|---|---|
| `plugin_rt_rt` | Lecture (onglet, récapitulatif), création (champ de la tâche), mise à jour, purge |
| `plugin_rt_affichage` | Lecture (*Info entité*, itinéraire) |

## Ce que lisent les autres plugins

Le plugin **RP** lit `glpi_plugin_rt_tickets` pour imprimer le temps de trajet sur les rapports d'intervention et
hotline, quand ses réglages le demandent et que RT est activé.
