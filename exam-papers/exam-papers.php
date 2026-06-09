<?php
/**
 * Plugin Name: Exam Papers Library
 * Plugin URI:  https://example.com/exam-papers
 * Description: Provides unsolved question papers for competitive exams in PDF format with category management, access control, and AdSense integration.
 * Version:     1.0.0
 * Author:      Exam Papers Team
 * Text Domain: exam-papers
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'EP_VERSION',     '1.0.0' );
define( 'EP_PLUGIN_FILE', __FILE__ );
define( 'EP_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'EP_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );

require_once EP_PLUGIN_DIR . 'includes/class-post-types.php';
require_once EP_PLUGIN_DIR . 'includes/class-taxonomies.php';
require_once EP_PLUGIN_DIR . 'includes/class-admin.php';
require_once EP_PLUGIN_DIR . 'includes/class-adsense.php';
require_once EP_PLUGIN_DIR . 'includes/class-user-access.php';
require_once EP_PLUGIN_DIR . 'includes/class-pdf-viewer.php';
require_once EP_PLUGIN_DIR . 'includes/class-frontend.php';

function ep_init() {
    EP_Post_Types::init();
    EP_Taxonomies::init();
    EP_Admin::init();
    EP_AdSense::init();
    EP_User_Access::init();
    EP_PDF_Viewer::init();
    EP_Frontend::init();
}
add_action( 'plugins_loaded', 'ep_init' );

register_activation_hook( __FILE__, 'ep_activate' );
function ep_activate() {
    EP_Post_Types::register();
    EP_Taxonomies::register();
    flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'ep_deactivate' );
function ep_deactivate() {
    flush_rewrite_rules();
}
