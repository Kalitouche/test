<?php
/**
 * Plugin Name: Fiche Structure – Personnalisation ACF
 * Description: Personnalise le formulaire ACF des fiches structure (drag & drop, shortcodes, tweaks admin).
 * Version: 1.0
 * Author: Nuxly Bayonne
 */

define('FICHE_STRUCTURE_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Inclusion des modules
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/acf-fields-config.php';
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/drag-interface.php';
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/shortcodes.php';
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/admin-tweaks.php';
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/acf-repartition-check.php';
require_once FICHE_STRUCTURE_PLUGIN_DIR . 'includes/acf-field-controls.php';
?>
