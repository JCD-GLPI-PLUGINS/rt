---
title: Tests et CI
parent: Documentation développeur
nav_order: 3
---

# Tests et CI

Le workflow `.github/workflows/ci.yml` tourne à chaque poussée sur la branche (`GLPI_11` ou `GLPI_12`), sur les
demandes de fusion, et à la demande (*workflow_dispatch*).

| Tâche | Ce qu'elle vérifie |
|---|---|
| **Syntaxe** | `php -l` sur chaque fichier, PHP 8.2 à 8.5 (GLPI 11) ou 8.3 à 8.5 (GLPI 12). |
| **GLPI — installation** | Vrai GLPI (11.0.12 ou 12.0.1) sur MariaDB, plugin installé et activé. |
| **GLPI — mise à jour** | Même chose en partant de la dernière release de la branche, puis `plugin:install --force`. |
| **Chargement des classes** | `.github/ci/load_classes.php` : chaque classe chargée contre le code de GLPI. |
| **Parcours des pages** | `.github/ci/smoke.py` : pages et onglets de GLPI (ticket, configuration, profil…) ; échoue sur une erreur 500 ou une ligne nouvelle dans `php-errors.log`. |
| **Règles du plugin** | `.github/ci/test_regles.php` (ci-dessous). |
| **Failles des dépendances** | `composer audit` ; non bloquant. |

## Le test des règles

`php .github/ci/test_regles.php <dossier GLPI>` démarre le noyau de GLPI et vérifie :

| Règle | Contrôle |
|---|---|
| Périmètre | Plus de bouton *Ajouter*, de chronomètre, ni de leurs réglages, droits et fichiers ; plus de style posé sur toute la page. |
| *Info entité* | Seulement sur la fiche d'un ticket. |
| Temps de trajet | Gardé quand la tâche est modifiée sans son formulaire ; modifié et remis à zéro par le formulaire. |
| Tâche supprimée | Son trajet part avec elle, les autres restent. |
| Réglages d'*Info entité* | Affichée par défaut, coupée par le réglage. |
| Reprise par Compléments | Anciens réglages et droits gardés tant que Compléments n'est pas installé, retirés ensuite. |
| Version de GLPI | La borne minimale du plugin est dans la série de GLPI de la branche. |
| Libellés | Plus de coquilles connues. |

Le calcul d'itinéraire n'est pas testé automatiquement : il se vérifie sur le GLPI 12 de
test (tickets fictifs MAIRIEEXEMPLE et CABINETDEMO) avant toute mise en production.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- les fichiers sont en LF : contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_RT_VERSION` dans `setup.php` et écrire la section du `CHANGELOG.md`.
2. Si la base change : colonne ajoutée dans l'`install()` de la classe concernée, sans supprimer la table.
3. Pousser, attendre la CI verte, créer la release (`rt-x.y.z_glpi11` et `rt-x.y.z_glpi12`, même numéro sur les deux branches).
