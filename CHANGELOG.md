# Journal des changements

## 1.6.7 — 2026-12-10

Les options Temps de trajet, Itinéraire et Info entité utilisent les cartes et les champs natifs de GLPI. La clé OpenRouteService enregistrée reste masquée.

Copier le dossier de la version prévue pour votre GLPI, puis choisir « Mettre à jour » et « Activer » dans **Configuration → Plugins**.

## 1.6.6 — 2026-11-30

- **Réglages** : *Info entité* s'allume et se coupe, et l'*itinéraire* (icône de carte) à part. Affichés par défaut, comme
  avant. *Info entité* coupée : la ligne de droit est grisée dans les profils, et gardée.
- **Tâche supprimée** : son temps de trajet part avec elle ; il restait compté dans les totaux du ticket. Les lignes d'avant
  cette version ne sont pas touchées.
- L'icône de carte n'apparaît plus quand l'entité n'a pas d'adresse.

Mise à jour : « Mettre à jour » puis « Activer » dans Configuration → Plugins (deux réglages ajoutés à la base).

## 1.6.5 — 2026-11-30

RT ne s'occupe plus que du trajet : temps de trajet, récapitulatif, *Info entité* et itinéraire.

- **Bouton « + Ajouter » du Demandeur et chronomètre : retirés.** Ils sont dans le plugin **Compléments** (1.1.0 ou plus), qui
  reprend leurs réglages et leurs droits. RT retire les siens à la mise à jour une fois que Compléments est installé ; sinon
  il les garde pour lui. Le mail d'identifiants (mot de passe en clair) disparaît avec eux.
- **Info entité** : seulement sur les tickets. Sur un problème ou un changement, elle affichait l'adresse du client du
  *ticket* portant le même numéro ; le calcul et la fenêtre d'itinéraire étaient aussi chargés sur toutes les autres fiches.
- **Temps de trajet effacé** : cocher une tâche « fait », la déplacer dans le planning ou la modifier depuis un autre plugin
  remettait son temps de trajet à zéro. Il n'est plus touché que par le formulaire de la tâche. Le message « Vous n'avez pas
  les droits pour mettre à jour le temps de trajet » n'apparaît plus dans ces cas.
- RT n'impose plus de style aux fenêtres et aux tableaux de toute la page du ticket.
- **Réglages** : l'onglet s'appelle *Temps de trajet* et ne garde que ses trois réglages.
- Droits relus au changement de profil : ceux de RT (le nom d'un autre plugin avait été recopié).

Mise à jour : **remplissez l'adresse de l'entité racine** (départ par défaut des itinéraires), installez et activez
Compléments, puis remplacez le dossier de RT, « Mettre à jour » et « Activer ».

## 1.6.4 — 2026-11-20

Licence (20/11/2026) : GNU GPL v3 ou ultérieure, la même pour tous les plugins ; texte complet dans `LICENSE`.

**Numéro commun avec GLPI 11.** La version pour GLPI 12 porte désormais le même numéro que celle pour GLPI 11 : **1.6.4** (elle s'appelait 1.7.1). Seule l'étiquette dit la série : `rt-1.6.4_glpi11` et `rt-1.6.4_glpi12`.

Depuis la 1.7.1 : liens vers la documentation sur le Forgejo de JCD ; itinéraire : départ lu dans l'entité racine ; désinstallation complète.

Aucun changement de base. Mise à jour : remplacer le dossier du plugin, puis « Mettre à jour » dans Configuration → Plugins (GLPI le propose, le numéro ayant changé), puis « Activer ».

## 1.7.1 — 2026-11-02

### Republication du 09/11/2026 (même numéro de version)

Copier les fichiers suffit : aucune modification de base.

- **Itinéraire, point de départ par défaut** : il était écrit en dur dans le plugin (l'adresse d'une agence).
  Il est lu dans l'adresse de l'entité racine (Administration → Entités → Entité racine → Adresse), avec ses
  coordonnées si elles sont saisies, sinon géocodé. Sans adresse ni position de l'appareil, la fenêtre l'indique.
  **Avant de mettre à jour**, renseignez l'adresse de l'entité racine.
- **Désinstallation** : les droits du plugin et le gabarit « RT Ajout Demandeur » sont maintenant retirés, en plus des
  tables.

### Republication du 08/11/2026 (même numéro de version)

Copier les fichiers suffit : aucune modification de base.

- **Sécurité, création d'un demandeur** : la fenêtre « Ajout d'un demandeur » appelait `front/traitement.php` en
  GET, paramètres dans l'adresse : un simple lien suffisait à créer un compte et à envoyer ses identifiants. L'appel
  passe en POST (GLPI ajoute son contrôle d'origine), la page refuse toute autre méthode, et elle exige désormais le
  droit « Ajout de demandeur » en plus du droit de modifier les tickets.
- **Fenêtre « Ajout d'un demandeur »** : la case d'envoi des identifiants porte un libellé (« Envoyer
  l'identifiant et le mot de passe par mail ») ; elle était seule à côté de « Courriels ».
- **Libellés** : « Couleur du texte du chronomètre », « récapitulatif », « entités », « Nombre total de tâches »,
  « Balises prises en charge »,
  « Clé API OpenRouteService (itinéraires) ».
- Le lien du plugin (Configuration → Plugins) mène à sa documentation.
- **Documentation** : https://jcd-glpi-plugins.github.io/rt/ (guides utilisateur, administrateur et développeur).
- CI : les règles ci-dessus sont vérifiées sur un vrai GLPI (`.github/ci/test_regles.php`).

**Après la mise à jour : cliquer « Mettre à jour » dans Configuration → Plugins.**

- Mails texte sans pièce jointe envoyés par la file d'attente de GLPI : plus d'avertissement « Undefined array
  key "attach_documents_to_notifications_for_anonymous" » quand ce réglage manque dans la base de GLPI (vu en
  production le 02/11/2026).
- Mise à jour lancée en console (`bin/console plugin:install`) : la version était lue dans la session, absente
  en console, et les migrations ne jouaient pas. Elle est lue désormais dans la constante du plugin (même
  valeur sur le web), comparée avec `version_compare`.
- Dépôt : workflows modèles retirés (Codacy, CodeQL, Defender, Fortify, SonarCloud, SonarQube, PHPMD,
  rust-clippy) : sans configuration ni secrets, ils échouaient chaque semaine. Remplacés par la CI.
- CI GitHub : syntaxe sur PHP 8.3 à 8.5, installation réelle dans GLPI 12.0.1, chargement de chaque classe,
  parcours des pages et de leurs onglets.
- **Réglages remis à zéro à chaque mise à jour** : l'installation supprimait puis recréait la table de
  configuration (couleurs et options du chrono, gabarit, clé ORS) et le gabarit « RT Ajout Demandeur ». La table et
  le gabarit sont conservés : seules les colonnes manquantes sont ajoutées, et le gabarit n'est rattaché à la
  configuration que si aucun gabarit valable n'y est choisi.

## 1.7.0 — 2026-10-12

Première version pour GLPI 12 (12.0.x). La série 1.6.x reste celle de GLPI 11.

- **Compatible GLPI 12 uniquement.** GLPI 12 déclare le type des propriétés de ses classes (`$rightname`,
  `$dohistory`…) ; une classe du plugin qui les redéfinit doit porter le même type, ce que GLPI 11 refuse. Les deux
  séries ne sont donc pas interchangeables.
- API retirées par GLPI 12 remplacées : `Plugin::getWebDir()`, `Toolbox::addslashes_deep()`, `Html::display*Error()`.
- Correction : `front/profile.form.php` contrôlait un droit inexistant.
- **Plus de jeton CSRF.** GLPI 12 contrôle l'origine de la requête (en-têtes `Sec-Fetch-Site` / `Origin`) : les
  champs `_glpi_csrf_token`, les en-têtes `X-Glpi-Csrf-Token` et les appels à `Session::checkCSRF()` /
  `getNewCSRFToken()` sont retirés.
- Inclusion de `inc/includes.php` retirée (obsolète).
- Aucune migration de base.

## 1.6.3 — 2026-10-06

- **Garanties d'envoi** : si la file d'attente est indisponible (écriture refusée, erreur de base), le mail part en direct comme avant — la file n'empêche jamais un envoi. Un mail envoyé aussitôt est mis en file avec une heure d'envoi décalée de 5 minutes, pour que la tâche « queuednotification » ne l'envoie pas une seconde fois pendant l'envoi immédiat.
- **Mail d'identifiants du nouveau demandeur envoyé par la file d'attente des notifications de GLPI**, aussitôt :
  la réponse à l'écran reste immédiate. En cas d'échec, le mail reste en file et GLPI le renvoie automatiquement
  (message à l'écran). Le mot de passe figure dans le mail : il reste dans la table de la file de GLPI jusqu'à son
  nettoyage. Visible dans Administration → File d'attente des notifications. Aucune migration de base.
