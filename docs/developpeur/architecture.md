---
title: Architecture
parent: Documentation développeur
nav_order: 1
---

# Architecture

## Les fichiers

| Fichier | Rôle |
|---|---|
| `setup.php` | Version, bornes GLPI, crochets (`plugin_init_rt`). |
| `hook.php` | Installation et désinstallation (chaque classe de `inc/` qui a `install()` / `uninstall()`), crochet de mise à jour d'une tâche. |
| `inc/ticket.class.php` | `PluginRtTicket` : onglet *Temps de trajet*, champ du formulaire de tâche, enregistrement du trajet, badge de la tâche, *Info entité*. |
| `inc/ticketconfig.class.php`, `templates/tickets/config.html.twig` | Section *Temps passé (tâches / trajets)* du panneau du ticket. |
| `inc/entity.class.php` | `PluginRtEntity::buildTimesTable()` : durée des tâches et des trajets d'un ticket. |
| `inc/config.class.php` | Configuration (une ligne). |
| `inc/profile.class.php` | Droits du plugin dans les profils. |
| `front/maps.form.php` | Fenêtre de l'itinéraire (Leaflet, OpenRouteService), incluse dans la page du ticket. |
| `front/config.form.php`, `front/profile.form.php`, `front/ticket.form.php` | Enregistrement de la configuration, des droits, des actions de l'onglet. |

## Crochets GLPI

| Crochet | Classe / fonction | Effet |
|---|---|---|
| `registerClass` | `PluginRtTicket`, `PluginRtConfig`, `PluginRtProfile` | Onglets du ticket, de la configuration, des profils. |
| `post_item_form` | `PluginRtTicket::formroutetime` | Champ *Temps de trajet* d'une tâche ; section *Temps passé* du ticket. |
| `item_add` | `PluginRtTicket::addroutetime` | Enregistre le trajet à l'ajout d'une tâche (suivi et solution passent aussi par là, sans champ). |
| `pre_item_update` (`TicketTask`) | `plugin_rt_item_update` | Met à jour le trajet quand la tâche est modifiée **par son formulaire** (champ `routetime_quantity` envoyé) ; toute autre modification le laisse tel quel. |
| `item_purge` (`TicketTask`, `Ticket`) | `PluginRtTicket::purgeRouteTime` | Retire le trajet d'une tâche (ou d'un ticket) supprimée. |
| `pre_show_item` | `PluginRtTicket::postShowItemNewTaskRT` | *Info entité* et bouton d'itinéraire, une fois par page, sur la fiche d'un **ticket** seulement, selon les réglages (`showinfo`, `showroute`) : GLPI appelle ce crochet pour toutes les fiches et pour chaque ligne du fil. |
| `post_show_item` (tâche) | `PluginRtTicket::postShowItemNewTicketRT` | Badge du temps de trajet sur la tâche. |

## Saisir un trajet

```mermaid
sequenceDiagram
    participant T as Technicien
    participant F as Formulaire de tâche
    participant G as GLPI (TicketTask)
    participant R as glpi_plugin_rt_tickets
    T->>F: durée + temps de trajet (routetime_quantity, en secondes)
    F->>G: ajout ou mise à jour de la tâche
    G->>R: item_add / pre_item_update : une ligne par tâche, en minutes
    R-->>T: onglet Temps de trajet, récapitulatif, rapport RP
```

## L'itinéraire

`front/maps.form.php` est inclus une fois dans la page du ticket. Le script :

1. prend la position du navigateur (`navigator.geolocation`), sinon l'adresse de l'entité racine ;
2. géocode l'adresse de l'entité (`/geocode/search`) puis calcule le trajet (`/v2/directions/<profil>/geojson`) sur
   `api.openrouteservice.org` avec la clé de la configuration ;
3. trace le trajet sur une carte Leaflet et propose Google Maps, Waze et Plans.
