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
| `glpi_plugin_rt_configs` | La configuration, une ligne : `showtimer`, `showactivatetimer`, `showPlayPauseButton`, `showColorTimer`, `showBackgroundTimer`, `showcolorbutton`, `showtime`, `fromonglettrajet`, `gabarit`, `mail`, `ORS_API_KEY`. |

Le champ du formulaire de tâche (`routetime_quantity`) est en **secondes** ; la table stocke des **minutes**. Les
totaux du ticket additionnent `glpi_tickettasks.actiontime` (secondes) et `routetime` (minutes).

L'installation crée aussi le gabarit de notification **RT Ajout Demandeur** (commentaire *Created by the plugin RT*).
La désinstallation supprime les deux tables ; le gabarit et les droits restent.

## Droits

| Droit (`glpi_profilerights.name`) | Niveaux utilisés |
|---|---|
| `plugin_rt_rt` | Lecture (onglet, récapitulatif), création (champ de la tâche), mise à jour, purge |
| `plugin_rt_affichage` | Lecture (*Info entité*, itinéraire) |
| `plugin_rt_chrono` | Lecture (chronomètre) |
| `plugin_rt_add` | Création (bouton *Ajouter* et `front/traitement.php`) |

## Ce que lisent les autres plugins

Le plugin **RP** lit `glpi_plugin_rt_tickets` pour imprimer le temps de trajet sur les rapports d'intervention et
hotline, quand ses réglages le demandent et que RT est activé.
