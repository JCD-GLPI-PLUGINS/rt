<?php

if (!defined('GLPI_ROOT')) {
   die("Sorry. You can't access directly to this file");
}

class PluginRtConfig extends CommonDBTM
{
   static private $_instance = null;

   function __construct()
   {
      global $DB;

      if ($DB->tableExists($this->getTable())) {
         $this->getFromDB(1);
      }
   }

   static function getInstance()
   {
      if (!isset(self::$_instance)) {
         self::$_instance = new self();
         if (!self::$_instance->getFromDB(1)) {
            self::$_instance->getEmpty();
         }
      }
      return self::$_instance;
   }

   static function getConfig($update = false)
   {
      static $config = null;
      if (is_null(self::$config)) {
         $config = new self();
      }
      if ($update) {
         $config->getFromDB(1);
      }
      return $config;
   }

   static function showConfigForm() //formulaire de configuration du plugin
   {
      $config = new self();
      $config->getFromDB(1);

      $config->showFormHeader(['colspan' => 4]);
      echo "<tr style='display:none'><td colspan='4'>";
      echo Html::hidden('plugin_rt_csrf_token', ['value' => Session::getNewCSRFToken(true)]);
      echo "</td></tr>";
      echo "<tr><th colspan='2'>" . __('Temps de trajet', 'rt') . "</th></tr>";

      echo "<tr class='tab_bg_1'>";
         echo "<td>" . __("Affichage du récapitulatif des durées dans le ticket.", "rt") . "</td><td>";
            Dropdown::showYesNo('showtime', $config->showTime(), -1);
         echo "</td>";
      echo "</tr>";

      echo "<tr class='tab_bg_1'>";
         echo "<td>" . __("Affichage de l'onglet temps de trajet dans le ticket.", "rt") . "</td><td>";
            Dropdown::showYesNo('fromonglettrajet', $config->fromOngletTrajet(), -1);
         echo "</td>";
      echo "</tr>";

      echo "<tr><th colspan='2'>" . __('Info entité', 'rt') . "</th></tr>";

      echo "<tr class='tab_bg_1'>";
         echo "<td>" . __("Afficher Info entité dans le ticket (adresse du client, lien vers ses tickets).", "rt") . "</td><td>";
            Dropdown::showYesNo('showinfo', (int)$config->showInfo(), -1);
         echo "</td>";
      echo "</tr>";

      echo "<tr class='tab_bg_1 rt-needs-info'>";
         echo "<td>" . __("Afficher l'itinéraire (icône de carte à côté de l'adresse).", "rt") . "</td><td>";
            Dropdown::showYesNo('showroute', (int)$config->showRoute(), -1);
         echo "</td>";
      echo "</tr>";

      echo "<tr class='tab_bg_1 rt-needs-route'>";
         echo "<td>" . __("Clé API OpenRouteService (itinéraires).", "rt") . "</td><td>";
            echo Html::input('ORS_API_KEY', ['value' => $config->ORS_API_KEY(), 'size' => 60]);// bouton configuration du bas de page line 1
         echo "</td>";
      echo "</tr>";

      // Réglage sans effet (Info entité ou itinéraire coupé) : grisé, sa valeur est gardée.
      echo Html::scriptBlock("$(function () {
         const info = $('select[name=showinfo]');
         const route = $('select[name=showroute]');
         const paint = () => {
            $('.rt-needs-info').css('opacity', info.val() === '1' ? '' : .45);
            $('.rt-needs-route').css('opacity', info.val() === '1' && route.val() === '1' ? '' : .45);
         };
         info.add(route).on('change', paint);
         paint();
      });");

      echo "<tr class='tab_bg_1'>";
      echo "<td class='center' colspan='2'>";
      echo "<input type='submit' class='submit' name='update' value=\"" . __('Save') . "\">";
      echo "</td>";
      echo "</tr>";
      $config->showFormButtons(['candel' => false]);
      return false;
   }

   // return fonction (retourn les values enregistrées en bdd)
   function fromOngletTrajet()
   {
      return ($this->fields['fromonglettrajet'] ? true : false);
   }
   function showTime()
   {
      return ($this->fields['showtime'] ? true : false);
   }
   function showInfo()
   {
      return (bool)($this->fields['showinfo'] ?? 1);
   }
   function showRoute()
   {
      return (bool)($this->fields['showroute'] ?? 1);
   }
   function ORS_API_KEY()
   {
      return ($this->fields['ORS_API_KEY']);
   }
   // return fonction

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
   {

      if ($item->getType() == 'Config') {
         return __('<span class="d-flex align-items-center"><i class="fa-solid fa-car me-2"></i>Temps de trajet</span>', "rt");
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
   {

      if ($item->getType() == 'Config') {
         self::showConfigForm();
      }
      return true;
   }

   static function install(Migration $migration)
   {
      global $DB;

      $default_charset = DBConnection::getDefaultCharset();
      $default_collation = DBConnection::getDefaultCollation();
      $default_key_sign = DBConnection::getDefaultPrimaryKeySignOption();

      $table = self::getTable();
      $config = new self();
      /*
       * La table n'est créée qu'à la première installation. Elle était supprimée puis recréée à chaque
       * installation, donc à chaque mise à jour : tous les réglages repartaient à leurs valeurs par défaut,
       * clé ORS comprise.
       */
      if (!$DB->tableExists($table)) {

         $migration->displayMessage("Installing $table");

         $query = "CREATE TABLE IF NOT EXISTS $table (
                  `id` int {$default_key_sign} NOT NULL auto_increment,
                  `fromonglettrajet` TINYINT NOT NULL DEFAULT '1',
                  `showtime` TINYINT NOT NULL DEFAULT '1',
                  `showinfo` TINYINT NOT NULL DEFAULT '1',
                  `showroute` TINYINT NOT NULL DEFAULT '1',
                  PRIMARY KEY (`id`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$default_charset} COLLATE={$default_collation} ROW_FORMAT=DYNAMIC;";
         $DB->doQuery($query) or die($DB->error());
         $config->add(['id' => 1,]);
      }

      // Mise à jour de la table si elle existe déjà
      if ($DB->tableExists($table)) {
         $migration->displayMessage("Updating $table");

         // Ajouter les nouvelles colonnes si elles n'existent pas
         // Toutes les colonnes, y compris celles du CREATE TABLE : la table n'est plus recréée,
         // une installation ancienne doit les recevoir une à une.
         $fieldsToAdd = [
            'fromonglettrajet' => "TINYINT NOT NULL DEFAULT '1'",
            'showtime' => "TINYINT NOT NULL DEFAULT '1'",
            'showinfo' => "TINYINT NOT NULL DEFAULT '1'",
            'showroute' => "TINYINT NOT NULL DEFAULT '1'",
         ];

         foreach ($fieldsToAdd as $field => $definition) {
            if (!$DB->fieldExists($table, $field)) {
               $query = "ALTER TABLE $table ADD `$field` $definition;";
               $DB->doQuery($query) or die($DB->error());
            }
         }
      }

      if (version_compare(PLUGIN_RT_VERSION, '1.5.3', '>')){
         // Vérifier si les colonnes existent déjà
         $columns = $DB->doQuery("SHOW COLUMNS FROM `$table`")->fetch_all(MYSQLI_ASSOC);

         // Liste des colonnes à vérifier
         $required_columns = [
            'ORS_API_KEY'
         ];

         // Liste pour les colonnes manquantes
         $missing_columns = array_diff($required_columns, array_column($columns, 'Field'));

         if (!empty($missing_columns)) {
            $query= "ALTER TABLE $table
               ADD COLUMN `ORS_API_KEY` TEXT DEFAULT NULL;";
            $DB->doQuery($query) or die($DB->error());
         }
      }

      /*
       * Bouton « + Ajouter » et chronomètre : partis dans le plugin Compléments. Leurs anciens réglages et leurs droits
       * sont retirés une fois repris par lui ; tant qu'il n'est pas installé, ils l'attendent ici.
       */
      if (Config::getConfigurationValues('plugin:complements') !== []) {
         $moved = ['showtimer', 'showColorTimer', 'showBackgroundTimer', 'showcolorbutton', 'showactivatetimer',
                   'showPlayPauseButton', 'gabarit', 'mail'];
         foreach ($moved as $field) {
            if ($DB->fieldExists($table, $field, false)) {
               $migration->dropField($table, $field);
            }
         }
         $migration->migrationOneTable($table);
         ProfileRight::deleteProfileRights(['plugin_rt_add', 'plugin_rt_chrono']);
      }
   }

   static function uninstall(Migration $migration)
   {
      global $DB;

      $table = self::getTable();
      if ($DB->TableExists($table)) {
         $migration->displayMessage("Uninstalling $table");
         $migration->dropTable($table);
      }

      // Gabarit créé par le plugin jusqu'à la 1.6.4 : supprimé définitivement, avec ses traductions et ses liens aux notifications.
      $template = new NotificationTemplate();
      $template->deleteByCriteria(['name' => 'RT Ajout Demandeur', 'comment' => 'Created by the plugin RT'], true);
   }
}
