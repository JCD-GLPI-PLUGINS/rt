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
| Création d'un demandeur | POST exigé (405 sinon) avant toute écriture ; droit `plugin_rt_add` exigé ; aucun paramètre lu dans `$_GET`. |
| Fenêtre *Ajout d'un demandeur* | Les deux appels partent en POST, sans paramètre dans l'adresse. |
| Version de GLPI | La borne minimale du plugin est dans la série de GLPI de la branche. |
| Libellés | Plus de coquilles connues. |

Le calcul d'itinéraire et l'envoi du mail ne sont pas testés automatiquement : ils se vérifient sur le GLPI 12 de
test (tickets fictifs MAIRIEEXEMPLE et CABINETDEMO) avant toute mise en production.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- fins de ligne : `inc/ticket.class.php` mélange CRLF et LF sur `GLPI_11`, plusieurs fichiers sont en CRLF ; modifier
  ligne par ligne en gardant la fin de chacune, et contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_RT_VERSION` dans `setup.php` et écrire la section du `CHANGELOG.md`.
2. Si la base change : colonne ajoutée dans l'`install()` de la classe concernée, sans supprimer la table.
3. Pousser, attendre la CI verte, créer la release (`rt-x.y.z_glpi11` et `rt-x.y.z_glpi12`, même numéro sur les deux branches).
