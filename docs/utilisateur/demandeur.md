---
title: Créer un demandeur
parent: Guide utilisateur
nav_order: 3
---

# Créer un demandeur

**Quand :** un client appelle et n'a pas encore de compte dans GLPI. Vous créez son compte sans quitter le ticket que
vous êtes en train d'ouvrir.

**Où :** dans un ticket, nouveau ou déjà ouvert, à côté du champ **Demandeur**, le bouton **Ajouter**.

![Le bouton Ajouter du champ Demandeur](../images/bouton_ajouter.png)

1. Cliquez sur **Ajouter** : la fenêtre **Ajout d'un demandeur** s'ouvre.
2. Choisissez l'**Entité du demandeur** (son entreprise, sa collectivité).
3. Saisissez son **Nom de famille**, son **Prénom**, son **Numéro de téléphone** et son **Courriel** : nom, prénom et
   courriel sont obligatoires.
4. Cochez **Envoyer l'identifiant et le mot de passe par mail** pour qu'il reçoive de quoi se connecter.
5. **Envoyer**.

![La fenêtre Ajout d'un demandeur](../images/demandeur.png)

Le compte est créé avec l'identifiant `prénom.nom` (en minuscules), le profil par défaut de GLPI, l'entité choisie et
un mot de passe tiré au hasard. Le résultat s'affiche dans la page à la fermeture de la fenêtre. Choisissez ensuite le
nouveau demandeur dans le champ **Demandeur** du ticket.

{: .note }
> La case d'envoi n'apparaît que si l'administrateur a autorisé l'envoi des identifiants par mail. Sans elle, le
> compte est créé mais personne ne reçoit le mot de passe : il faudra en donner un au demandeur (par exemple par
> *Mot de passe oublié*, si GLPI le propose).

Si un compte `prénom.nom` existe déjà, la création échoue : cherchez d'abord la personne dans le champ **Demandeur**.
