<?php
/**
 * Règles du plugin RT vérifiées sur un vrai GLPI (base jetable de la CI, plugin installé et activé).
 *
 *  - création d'un demandeur : POST seulement (une adresse GET se déclenche d'un simple lien), droit « Ajout de
 *    demandeur » exigé en plus du droit de modifier les tickets, paramètres lus dans $_POST ;
 *  - l'appel de la fenêtre « Ajout d'un demandeur » part en POST, sans paramètre dans l'adresse ;
 *  - la borne minimale de GLPI correspond à la série de la branche ;
 *  - libellés sans coquilles ;
 *  - itinéraire : départ par défaut lu dans l'entité racine, plus aucune adresse écrite en dur ;
 *  - désinstallation (en dernier) : tables, droits des profils et gabarit de notification retirés.
 *
 * Usage : php test_regles.php <dossier GLPI>
 */

$glpi = rtrim($argv[1], '/');
chdir($glpi);
require "$glpi/vendor/autoload.php";
$kernel = new \Glpi\Kernel\Kernel();
$kernel->boot();

$failures = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$failures): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . ($ok || $detail === '' ? '' : " — $detail") . "\n";
    if (!$ok) {
        $failures++;
    }
};
$plugin = "$glpi/plugins/rt";

// --- Création d'un demandeur ----------------------------------------------------------------------------------
$traitement = (string) file_get_contents("$plugin/front/traitement.php");
$check('demandeur : méthode POST exigée', str_contains($traitement, "(\$_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'")
    && str_contains($traitement, 'http_response_code(405)'));
$check('demandeur : droit « Ajout de demandeur » exigé', str_contains($traitement, "Session::haveRight('plugin_rt_add', CREATE)"));
$check('demandeur : plus aucun paramètre lu dans $_GET', !str_contains($traitement, '$_GET['));
$posPost = strpos($traitement, "!== 'POST'");
$posWrite = strpos($traitement, '$user->add(');
$check('demandeur : refus avant toute écriture', $posPost !== false && $posWrite !== false && $posPost < $posWrite);

$ticket = (string) file_get_contents("$plugin/inc/ticket.class.php");
$check('fenêtre : plus d\'appel GET avec paramètres dans l\'adresse', !str_contains($ticket, 'traitement.php?lastname='));
$check('fenêtre : deux appels POST vers traitement.php', substr_count($ticket, 'url: url + "/front/traitement.php",') === 2
    && substr_count($ticket, 'type: "POST",') >= 2);

// --- Borne de GLPI ----------------------------------------------------------------------------------------------
$setup = (string) file_get_contents("$plugin/setup.php");
preg_match('/PLUGIN_RT_MIN_GLPI",\s*"(\d+)\./', $setup, $m);
$major = (int) explode('.', GLPI_VERSION)[0];
$check('setup : version minimale de GLPI dans la série de la branche', isset($m[1]) && (int) $m[1] === $major,
    ($m[1] ?? '?') . ' / GLPI ' . GLPI_VERSION);

// --- Libellés ---------------------------------------------------------------------------------------------------
$texts = (string) file_get_contents("$plugin/inc/config.class.php") . (string) file_get_contents("$plugin/inc/profile.class.php") . $ticket;
foreach (['Couleur du text du', 'prisent en charge', 'recapitulatif', 'entitées', 'Nombres total', 'Token ORS Maps'] as $typo) {
    $check("libellés : plus de « $typo »", !str_contains($texts, $typo));
}

// --- Itinéraire : départ par défaut ------------------------------------------------------------------------------
$maps = (string) file_get_contents("$plugin/front/maps.form.php");
$check('itinéraire : plus d\'adresse de départ écrite en dur', !str_contains($maps, 'Metman') && !str_contains($maps, '49.1145'));
$check('itinéraire : départ lu dans l\'entité racine', str_contains($maps, '$rt_root->getFromDB(0)'));
$check('itinéraire : départ sans coordonnées géocodé', str_contains($maps, "await geocodeORS(ORIGIN.label)"));

// --- Désinstallation (en dernier : le plugin est retiré) ---------------------------------------------------------
global $DB;
$rights = array_column(PluginRtProfile::getAllRights(true), 'field');
ProfileRight::addProfileRights($rights); // comme après le premier changement de profil
$check('avant désinstallation : droits présents', countElementsInTable('glpi_profilerights', ['name' => $rights]) > 0);
$check('avant désinstallation : gabarit présent',
    countElementsInTable('glpi_notificationtemplates', ['name' => 'RT Ajout Demandeur', 'comment' => 'Created by the plugin RT']) === 1);
$templates_id = (int) ($DB->request(['SELECT' => 'id', 'FROM' => 'glpi_notificationtemplates',
    'WHERE' => ['name' => 'RT Ajout Demandeur']])->current()['id'] ?? 0);
$p = new Plugin();
$p->getFromDBbyDir('rt');
$p->uninstall($p->getID());
$check('désinstallation : tables retirées', !$DB->tableExists('glpi_plugin_rt_configs') && !$DB->tableExists('glpi_plugin_rt_tickets'));
$check('désinstallation : droits retirés de tous les profils', countElementsInTable('glpi_profilerights', ['name' => $rights]) === 0);
$check('désinstallation : gabarit retiré', countElementsInTable('glpi_notificationtemplates', ['name' => 'RT Ajout Demandeur']) === 0);
$check('désinstallation : traductions du gabarit retirées',
    countElementsInTable('glpi_notificationtemplatetranslations', ['notificationtemplates_id' => $templates_id]) === 0);

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
