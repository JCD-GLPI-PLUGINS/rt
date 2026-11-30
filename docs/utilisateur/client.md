---
title: Le client et son itinéraire
parent: Guide utilisateur
nav_order: 2
---

# Le client et son itinéraire

## Info entité

Dans le panneau de droite d'un ticket, **Info entité** donne la description et l'adresse du client (l'entité du
ticket), telles qu'elles sont saisies dans GLPI. Elle n'apparaît que sur les tickets.

![Info entité](../images/info_entite.png)

- Le **texte** est un lien : il ouvre la liste des tickets de ce client, les plus récents en premier.
- L'**icône de carte** à droite ouvre l'**itinéraire** jusqu'au client (si l'administrateur l'a laissée et si l'entité a une
  adresse).

## L'itinéraire

La fenêtre **Itinéraire** calcule le trajet jusqu'à l'adresse du client :

- **Départ** : votre position, si le navigateur l'autorise (il vous le demande la première fois) ; sinon l'adresse
  de départ par défaut (celle de l'entité racine) ;
- **Arrivée** : l'adresse de l'entité ;
- la **distance**, la **durée** et les étapes, sur une carte ;
- le **mode** : voiture, poids-lourd (avec hauteur, largeur, longueur, poids, charge par essieu, matières
  dangereuses), vélo ou à pied ; **Éviter péages**, **Éviter ferries** ; **Recalculer avec ces paramètres** ;
- trois boutons pour continuer le guidage dans **Google Maps**, **Waze** ou **Plans** (Apple).

Le calcul passe par le service OpenRouteService : sans la clé que l'administrateur doit enregistrer, la fenêtre
affiche *Clé OpenRouteService manquante* (voir le [dépannage](../administrateur/depannage.md)).
