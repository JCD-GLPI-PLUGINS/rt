<?php
/**
 * Règles du plugin RT vérifiées sur un vrai GLPI (base jetable de la CI, plugin installé et activé).
 *
 *  - périmètre : plus de bouton « + Ajouter » ni de chronomètre (passés dans Compléments), plus de style posé sur toute
 *    la page ;
 *  - Info entité : seulement sur la fiche d'un ticket ;
 *  - temps de trajet : gardé quand la tâche est modifiée sans son formulaire (case « fait », planning…) ;
 *  - tâche supprimée : son trajet part avec elle ; Info entité et itinéraire réglables ;
 *  - anciens réglages et droits : gardés tant que Compléments n'est pas installé, retirés ensuite ;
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

// --- Périmètre --------------------------------------------------------------------------------------------------
$ticket = (string) file_get_contents("$plugin/inc/ticket.class.php");
$setup  = (string) file_get_contents("$plugin/setup.php");
foreach (['inc/chrono.class.php', 'inc/mailqueue.class.php', 'front/traitement.php'] as $gone) {
    $check("périmètre : $gone retiré", !file_exists("$plugin/$gone"));
}
$check('périmètre : plus de bouton ni de fenêtre de création', !str_contains($ticket, 'AddUser') && !str_contains($ticket, 'plugin_rt_add'));
$check('périmètre : plus de chronomètre', !str_contains($setup, 'Chrono') && !str_contains($setup, 'pre_item_form'));
$check('périmètre : plus de style posé sur toute la page', !str_contains($ticket, '.modal-dialog') && !str_contains($ticket, '.table td'));
$fields = array_column(PluginRtProfile::getAllRights(true), 'field');
$check('périmètre : droits du trajet seulement', $fields === ['plugin_rt_rt', 'plugin_rt_affichage'], implode(', ', $fields));

// --- Info entité : seulement sur un ticket ------------------------------------------------------------------------
ob_start();
PluginRtTicket::postShowItemNewTaskRT(['item' => new Problem(), 'options' => []]);
PluginRtTicket::postShowItemNewTaskRT(['item' => new Computer(), 'options' => []]);
PluginRtTicket::postShowItemNewTaskRT(['options' => []]);
$check('Info entité : rien hors d\'un ticket', ob_get_clean() === '');

// --- Trajet gardé quand la tâche est modifiée sans son formulaire ---------------------------------------------------
$_SESSION['glpiactiveprofile']['plugin_rt_rt'] = ALLSTANDARDRIGHT;
$DB->insert('glpi_plugin_rt_tickets', ['tasks_id' => 999999, 'tickets_id' => 999999, 'routetime' => 30]);
$task = new TicketTask();
$task->fields = ['id' => 999999, 'tickets_id' => 999999];
$stored = static fn(): int => (int) $DB->request(['FROM' => 'glpi_plugin_rt_tickets', 'WHERE' => ['tasks_id' => 999999]])->current()['routetime'];
$task->input = ['id' => 999999, 'state' => 2];
PluginRtTicket::updateroutetime($task);
$check('trajet : gardé quand la tâche est seulement cochée', $stored() === 30, (string) $stored());
$task->input = ['id' => 999999, 'routetime_quantity' => 3600];
PluginRtTicket::updateroutetime($task);
$check('trajet : modifié par le formulaire de la tâche', $stored() === 60, (string) $stored());
$task->input = ['id' => 999999, 'routetime_quantity' => 0];
PluginRtTicket::updateroutetime($task);
$check('trajet : remis à zéro exprès', $stored() === 0, (string) $stored());
$DB->delete('glpi_plugin_rt_tickets', ['tasks_id' => 999999]);

// --- Trajet d'une tâche supprimée -----------------------------------------------------------------------------------
$ci_ticket = (new Ticket())->add(['name' => 'RT CI', 'content' => 'CI', 'entities_id' => 0, '_auto_import' => true]);
$ci_task = (new TicketTask())->add(['tickets_id' => $ci_ticket, 'content' => 'CI', 'state' => 1]);
$ci_keep = (new TicketTask())->add(['tickets_id' => $ci_ticket, 'content' => 'CI 2', 'state' => 1]);
foreach ([$ci_task, $ci_keep] as $ci_id) {
    $DB->delete('glpi_plugin_rt_tickets', ['tasks_id' => $ci_id]);
    $DB->insert('glpi_plugin_rt_tickets', ['tasks_id' => $ci_id, 'tickets_id' => $ci_ticket, 'routetime' => 15]);
}
PluginRtTicket::purgeRouteTime((static function (int $id): TicketTask { $t = new TicketTask(); $t->getFromDB($id); return $t; })((int) $ci_task));
$check('tâche supprimée : son trajet part', countElementsInTable('glpi_plugin_rt_tickets', ['tasks_id' => $ci_task]) === 0);
$check('tâche supprimée : les autres trajets restent', countElementsInTable('glpi_plugin_rt_tickets', ['tasks_id' => $ci_keep]) === 1);
$check('tâche supprimée : crochet déclaré', str_contains($setup, "\$PLUGIN_HOOKS['item_purge']['rt']"));
$DB->delete('glpi_plugin_rt_tickets', ['tickets_id' => $ci_ticket]);

// --- Réglages d'Info entité -------------------------------------------------------------------------------------------
$ci_config = new PluginRtConfig();
$check('réglages : Info entité et itinéraire affichés par défaut', $ci_config->showInfo() && $ci_config->showRoute());
$DB->update('glpi_plugin_rt_configs', ['showinfo' => 0], ['id' => 1]);
$check('réglages : Info entité coupée', !(new PluginRtConfig())->showInfo());
$DB->update('glpi_plugin_rt_configs', ['showinfo' => 1], ['id' => 1]);

// --- Anciens réglages et droits -----------------------------------------------------------------------------------
global $DB;
$DB->doQuery("ALTER TABLE `glpi_plugin_rt_configs` ADD `showtimer` TINYINT NOT NULL DEFAULT '1', ADD `gabarit` INT NOT NULL DEFAULT '0'");
ProfileRight::addProfileRights(['plugin_rt_add']);
$reinstall = static function (): void {
    $migration = new Migration(PLUGIN_RT_VERSION);
    ob_start();
    PluginRtConfig::install($migration);
    $migration->executeMigration();
    ob_end_clean();
};
$columns = static fn(): array => array_column($DB->doQuery('SHOW COLUMNS FROM `glpi_plugin_rt_configs`')->fetch_all(MYSQLI_ASSOC), 'Field');
Config::deleteConfigurationValues('plugin:complements', array_keys(Config::getConfigurationValues('plugin:complements')));
$reinstall();
$check('reprise : gardés sans Compléments', in_array('showtimer', $columns(), true)
    && countElementsInTable('glpi_profilerights', ['name' => 'plugin_rt_add']) > 0);
Config::setConfigurationValues('plugin:complements', ['chrono_active' => 1]);
$reinstall();
$check('reprise : retirés avec Compléments', array_intersect($columns(), ['showtimer', 'gabarit']) === []
    && countElementsInTable('glpi_profilerights', ['name' => 'plugin_rt_add']) === 0);
$check('reprise : réglages du trajet gardés', array_diff(['showtime', 'fromonglettrajet', 'ORS_API_KEY'], $columns()) === []);
Config::deleteConfigurationValues('plugin:complements', ['chrono_active']);

// --- Borne de GLPI ----------------------------------------------------------------------------------------------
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
$rights = array_column(PluginRtProfile::getAllRights(true), 'field');
foreach ($rights as $right) { // comme après le premier changement de profil
    if (countElementsInTable('glpi_profilerights', ['name' => $right]) === 0) {
        ProfileRight::addProfileRights([$right]);
    }
}
$check('avant désinstallation : droits présents', countElementsInTable('glpi_profilerights', ['name' => $rights]) > 0);
// Gabarit laissé par une version d'avant la 1.6.5.
$templates_id = (new NotificationTemplate())->add(['name' => 'RT Ajout Demandeur', 'itemtype' => 'Ticket', 'comment' => 'Created by the plugin RT']);
$p = new Plugin();
$p->getFromDBbyDir('rt');
$p->uninstall($p->getID());
$check('désinstallation : tables retirées', !$DB->tableExists('glpi_plugin_rt_configs', false) && !$DB->tableExists('glpi_plugin_rt_tickets', false));
$check('désinstallation : droits retirés de tous les profils', countElementsInTable('glpi_profilerights', ['name' => $rights]) === 0);
$check('désinstallation : ancien gabarit retiré', countElementsInTable('glpi_notificationtemplates', ['id' => $templates_id]) === 0);

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
