<?php
/**
 * Plugin Name:       Cedar Hintwise – Client Handbook & Admin Help
 * Plugin URI:        https://wordpress.org/plugins/cedar-hintwise/
 * Description:       A how-to handbook inside wp-admin for the people who run the site: ready-made guides that match the site, help pinned to the exact screens where it is needed, and your contact details one click away.
 * Version:           1.1.0
 * Requires at least: 6.3
 * Requires PHP:      8.0
 * Author:            Cedar Plugins
 * Author URI:        https://profiles.wordpress.org/cedarplugins/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cedar-hintwise
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

// Free and Pro installed together: let Freemius keep only one of them active.
if ( defined( 'HINTWISE_VERSION' ) ) {
	if ( function_exists( 'hintwise_fs' ) && hintwise_fs() ) {
		hintwise_fs()->set_basename( file_exists( __DIR__ . '/pro/class-hintwise-pro__premium_only.php' ), __FILE__ );
	}
	return;
}

define( 'HINTWISE_VERSION', '1.1.0' );
define( 'HINTWISE_FILE', __FILE__ );
define( 'HINTWISE_DIR', plugin_dir_path( __FILE__ ) );
define( 'HINTWISE_URL', plugin_dir_url( __FILE__ ) );

require_once HINTWISE_DIR . 'includes/freemius.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-text.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-settings.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-docs.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-screens.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-library.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-transfer.php';
require_once HINTWISE_DIR . 'includes/class-hintwise-wp-help.php';

if ( file_exists( HINTWISE_DIR . 'pro/class-hintwise-pro__premium_only.php' ) ) {
	require_once HINTWISE_DIR . 'pro/class-hintwise-pro__premium_only.php';
}

/**
 * Boot the plugin.
 */
function hintwise_boot() {
	Hintwise_Docs::init();
	if ( is_admin() ) {
		require_once HINTWISE_DIR . 'includes/class-hintwise-admin.php';
		require_once HINTWISE_DIR . 'includes/class-hintwise-handbook.php';
		require_once HINTWISE_DIR . 'includes/class-hintwise-panel.php';
		require_once HINTWISE_DIR . 'includes/class-hintwise-dashboard.php';
		Hintwise_Admin::init();
		Hintwise_Handbook::init();
		Hintwise_Panel::init();
		Hintwise_Dashboard::init();
	}
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		require_once HINTWISE_DIR . 'includes/class-hintwise-cli.php';
		WP_CLI::add_command( 'hintwise', 'Hintwise_CLI' );
	}
	if ( class_exists( 'Hintwise_Pro' ) && hintwise_is_pro() ) {
		Hintwise_Pro::init();
	}
}
add_action( 'plugins_loaded', 'hintwise_boot' );
