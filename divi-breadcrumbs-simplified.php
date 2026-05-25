<?php
/**
 * Plugin Name: Divi Breadcrumbs Simplified
 * Description: A Divi Builder breadcrumbs module with home, separator, link, and icon controls.
 * Version: 0.1.2
 * Author: Bartosz "Bart" Klemensowski
 * Author URI: https://skylandnj.com
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: divi-breadcrumbs-simplified
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DBS_PLUGIN_FILE', __FILE__ );
define( 'DBS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DBS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DBS_PLUGIN_VERSION', '0.1.2' );

add_action( 'init', 'dbs_load_textdomain' );
add_action( 'wp_enqueue_scripts', 'dbs_enqueue_frontend_styles' );
add_action( 'divi_extensions_init', 'dbs_initialize_extension' );

/**
 * Load plugin translations.
 *
 * @return void
 */
function dbs_load_textdomain() {
	load_plugin_textdomain( 'divi-breadcrumbs-simplified', false, dirname( plugin_basename( DBS_PLUGIN_FILE ) ) . '/languages' );
}

/**
 * Load the small baseline stylesheet used by the module markup.
 *
 * @return void
 */
function dbs_enqueue_frontend_styles() {
	wp_enqueue_style(
		'dbs-breadcrumbs',
		DBS_PLUGIN_URL . 'assets/css/divi-breadcrumbs-simplified.css',
		array(),
		DBS_PLUGIN_VERSION
	);
}

/**
 * Bootstrap the Divi extension class.
 *
 * @return void
 */
function dbs_initialize_extension() {
	require_once DBS_PLUGIN_DIR . 'includes/class-dbs-extension.php';
}
