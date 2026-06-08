<?php
/**
 * Plugin Name:       Exam Archive Pro
 * Plugin URI:        https://example.com/exam-archive-pro
 * Description:       Manages previous-year exam papers with PDF viewer, membership access, downloads, referrals, and analytics.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Author:            Your Name
 * Author URI:        https://example.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       exam-archive-pro
 * Domain Path:       /languages
 *
 * @package ExamArchivePro
 */

declare( strict_types=1 );

namespace ExamArchivePro;

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin version.
define( 'EXAM_ARCHIVE_PRO_VERSION', '1.0.0' );

// Absolute path to the plugin directory (with trailing slash).
define( 'EXAM_ARCHIVE_PRO_DIR', plugin_dir_path( __FILE__ ) );

// Plugin URL (with trailing slash).
define( 'EXAM_ARCHIVE_PRO_URL', plugin_dir_url( __FILE__ ) );

// Basename for use in activation/deactivation hooks.
define( 'EXAM_ARCHIVE_PRO_BASENAME', plugin_basename( __FILE__ ) );

// Minimum required WordPress version.
define( 'EXAM_ARCHIVE_PRO_MIN_WP', '6.4' );

// Minimum required PHP version.
define( 'EXAM_ARCHIVE_PRO_MIN_PHP', '8.2' );

/**
 * Check environment requirements before loading anything else.
 * Shows an admin notice and bails early if requirements are not met.
 */
function exam_archive_pro_check_requirements(): bool {
	global $wp_version;

	if ( version_compare( PHP_VERSION, EXAM_ARCHIVE_PRO_MIN_PHP, '<' ) ) {
		add_action(
			'admin_notices',
			static function () {
				$message = sprintf(
					/* translators: 1: required PHP version, 2: current PHP version */
					esc_html__( 'Exam Archive Pro requires PHP %1$s or higher. Your server is running PHP %2$s.', 'exam-archive-pro' ),
					EXAM_ARCHIVE_PRO_MIN_PHP,
					PHP_VERSION
				);
				printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
			}
		);
		return false;
	}

	if ( version_compare( $wp_version, EXAM_ARCHIVE_PRO_MIN_WP, '<' ) ) {
		add_action(
			'admin_notices',
			static function () use ( $wp_version ) {
				$message = sprintf(
					/* translators: 1: required WP version, 2: current WP version */
					esc_html__( 'Exam Archive Pro requires WordPress %1$s or higher. You are running %2$s.', 'exam-archive-pro' ),
					EXAM_ARCHIVE_PRO_MIN_WP,
					$wp_version
				);
				printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
			}
		);
		return false;
	}

	return true;
}

/**
 * Load the Composer autoloader.
 * If it does not exist, show an admin notice (vendor/ not installed).
 */
function exam_archive_pro_load_autoloader(): bool {
	$autoloader = EXAM_ARCHIVE_PRO_DIR . 'vendor/autoload.php';

	if ( ! file_exists( $autoloader ) ) {
		add_action(
			'admin_notices',
			static function () {
				$message = esc_html__( 'Exam Archive Pro: Composer dependencies are missing. Run "composer install" in the plugin directory.', 'exam-archive-pro' );
				printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
			}
		);
		return false;
	}

	require_once $autoloader;
	return true;
}

/**
 * Primary plugin bootstrap sequence.
 * Runs on `plugins_loaded` at priority 10.
 */
function exam_archive_pro_bootstrap(): void {
	if ( ! exam_archive_pro_check_requirements() ) {
		return;
	}

	if ( ! exam_archive_pro_load_autoloader() ) {
		return;
	}

	// Hand off to the Plugin singleton — all further wiring is done there.
	Plugin::getInstance()->boot();
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\\exam_archive_pro_bootstrap', 10 );

// Activation hook — runs before `plugins_loaded`, so we call it statically.
register_activation_hook(
	__FILE__,
	static function () {
		require_once EXAM_ARCHIVE_PRO_DIR . 'vendor/autoload.php';
		Plugin::getInstance()->activate();
	}
);

// Deactivation hook.
register_deactivation_hook(
	__FILE__,
	static function () {
		require_once EXAM_ARCHIVE_PRO_DIR . 'vendor/autoload.php';
		Plugin::getInstance()->deactivate();
	}
);
