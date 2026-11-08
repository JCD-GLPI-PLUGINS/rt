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
| `inc/ticket.class.php` | `PluginRtTicket` : onglet *Temps de trajet*, champ du formulaire de tâche, enregistrement du trajet, *Info entité*, bouton et fenêtre *Ajout d'un demandeur*. |
| `inc/ticketconfig.class.php`, `templates/tickets/config.html.twig` | Section *Temps passé (tâches / trajets)* du panneau du ticket. |
| `inc/entity.class.php` | `PluginRtEntity::buildTimesTable()` : durée des tâches et des trajets d'un ticket. |
| `inc/chrono.class.php` | Chronomètre (badge et script). |
| `inc/config.class.php` | Configuration (une ligne), gabarit *RT Ajout Demandeur*. |
| `inc/profile.class.php` | Droits du plugin dans les profils. |
| `inc/mailqueue.class.php` | Mail par la file des notifications de GLPI, repli en envoi direct. |
| `front/traitement.php` | Création d'un demandeur (POST, réponse JSON). |
| `front/maps.form.php` | Fenêtre de l'itinéraire (Leaflet, OpenRouteService), incluse dans la page du ticket. |
| `front/config.form.php`, `front/profile.form.php`, `front/ticket.form.php` | Enregistrement de la configuration, des droits, des actions de l'onglet. |

## Crochets GLPI

| Crochet | Classe / fonction | Effet |
|---|---|---|
| `registerClass` | `PluginRtTicket`, `PluginRtConfig`, `PluginRtProfile` | Onglets du ticket, de la configuration, des profils. |
| `post_item_form` | `PluginRtTicket::formroutetime` | Champ *Temps de trajet* d'une tâche ; section *Temps passé* du ticket. |
| `item_add` | `PluginRtTicket::addroutetime` | Enregistre le trajet à l'ajout d'une tâche (suivi et solution passent aussi par là, sans champ). |
| `pre_item_update` (`TicketTask`) | `plugin_rt_item_update` | Met à jour le trajet quand la tâche est modifiée. |
| `pre_show_item` | `PluginRtTicket::postShowItemNewTaskRT` | *Info entité*, bouton d'itinéraire et bouton *Ajouter* du champ *Demandeur*, une fois par page. |
| `post_show_item` | `PluginRtTicket::postShowItemNewTicketRT` | Bouton *Ajouter* du champ *Demandeur* (même fenêtre ; le bouton n'est ajouté qu'une fois). |
| `pre_item_form` | `PluginRtChrono::postShowItemChrono` | Chronomètre (si le droit est ouvert). |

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

## Créer un demandeur

```mermaid
flowchart LR
    A["Bouton Ajouter<br/>(champ Demandeur)"] --> B["Fenêtre Ajout d'un demandeur"]
    B -->|"POST jQuery"| C{"traitement.php"}
    C -->|"pas POST"| X["405"]
    C -->|"droits ou entité refusés"| Y["403"]
    C -->|"champs invalides"| Z["400"]
    C -->|"ok"| D["User + courriel + entité"]
    D -->|"case cochée"| E["Mail d'identifiants<br/>(gabarit, file GLPI)"]
```

`traitement.php` n'accepte que **POST** : une adresse GET qui créait un compte pouvait être déclenchée par un simple
lien (falsification de requête). Il exige la session, le droit de modifier les tickets, le droit `plugin_rt_add`
(création) et l'accès à l'entité. Le mot de passe est tiré par `random_int()` et stocké haché (`password_hash`).

## L'itinéraire

`front/maps.form.php` est inclus une fois dans la page du ticket. Le script :

1. prend la position du navigateur (`navigator.geolocation`), sinon une origine par défaut définie en tête du fichier
   (`$ORIGIN_LABEL`, `$ORIGIN_LAT`, `$ORIGIN_LON`) ;
2. géocode l'adresse de l'entité (`/geocode/search`) puis calcule le trajet (`/v2/directions/<profil>/geojson`) sur
   `api.openrouteservice.org` avec la clé de la configuration ;
3. trace le trajet sur une carte Leaflet et propose Google Maps, Waze et Plans.
