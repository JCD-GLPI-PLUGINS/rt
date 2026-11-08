---
title: Le client et son itinéraire
parent: Guide utilisateur
nav_order: 2
---

# Le client et son itinéraire

## Info entité

Dans le panneau de droite d'un ticket, **Info entité** donne la description et l'adresse du client (l'entité du
ticket), telles qu'elles sont saisies dans GLPI.

![Info entité](../images/info_entite.png)

- Le **texte** est un lien : il ouvre la liste des tickets de ce client, les plus récents en premier.
- L'**icône de carte** à droite ouvre l'**itinéraire** jusqu'au client.

## L'itinéraire

La fenêtre **Itinéraire** calcule le trajet jusqu'à l'adresse du client :

- **Départ** : votre position, si le navigateur l'autorise (il vous le demande la première fois) ; sinon l'adresse
  de départ par défaut de l'agence ;
- **Arrivée** : l'adresse de l'entité ;
- la **distance**, la **durée** et les étapes, sur une carte ;
- le **mode** : voiture, poids-lourd (avec hauteur, largeur, longueur, poids, charge par essieu, matières
  dangereuses), vélo ou à pied ; **Éviter péages**, **Éviter ferries** ; **Recalculer avec ces paramètres** ;
- trois boutons pour continuer le guidage dans **Google Maps**, **Waze** ou **Plans** (Apple).

Le calcul passe par le service OpenRouteService : sans la clé que l'administrateur doit enregistrer, la fenêtre
affiche *Clé OpenRouteService manquante* (voir le [dépannage](../administrateur/depannage.md)).

## Le chronomètre

En haut de la page, à côté de la recherche, un **chronomètre** mesure le temps passé sur la page : pratique pour
remplir ensuite la durée d'une tâche.

![Le chronomètre](../images/chrono.png)

- ▶ démarre ou met en pause, ⟳ remet à zéro (si l'administrateur a laissé ces boutons) ;
- selon le réglage, il démarre tout seul à l'ouverture du ticket.

Le chronomètre ne remplit rien et ne garde rien : il repart de zéro quand vous changez de page.
