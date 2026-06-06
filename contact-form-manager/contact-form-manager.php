<?php
/**
 * Plugin Name: Contact Form Manager
 * Plugin URI:  https://example.com/contact-form-manager
 * Description: Adds a contact form with name, email, phone and message fields. Saves submissions to the database, sends notification emails, and provides an admin report with sorting and filtering.
 * Version:     1.0.0
 * Author:      Your Name
 * License:     GPL-2.0+
 * Text Domain: cfm
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CFM_VERSION',     '1.0.0' );
define( 'CFM_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'CFM_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'CFM_TABLE_NAME',  'cfm_submissions' );

require_once CFM_PLUGIN_DIR . 'includes/class-cfm-db.php';
require_once CFM_PLUGIN_DIR . 'includes/class-cfm-form.php';
require_once CFM_PLUGIN_DIR . 'includes/class-cfm-mailer.php';
require_once CFM_PLUGIN_DIR . 'admin/class-cfm-admin.php';

register_activation_hook( __FILE__, array( 'CFM_DB', 'create_table' ) );

add_action( 'plugins_loaded', array( 'CFM_Form',  'init' ) );
add_action( 'plugins_loaded', array( 'CFM_Admin', 'init' ) );
