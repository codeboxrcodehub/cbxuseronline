<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://codeboxr.com
 * @since             1.0.0
 * @package           CBXUserOnline
 *
 * @wordpress-plugin
 * Plugin Name:       CBX User Online & Last Login
 * Plugin URI:        https://codeboxr.com/product/cbx-user-online-for-wordpress
 * Description:       This plugin shows WordPress online users and records last login
 * Version:           2.0.1
 * Author:            codeboxr
 * Author URI:        https://codeboxr.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       cbxuseronline
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

//plugin definition specific constants
defined( 'CBXUSERONLINE_PLUGIN_NAME' ) or define( 'CBXUSERONLINE_PLUGIN_NAME', 'cbxuseronline' );
defined( 'CBXUSERONLINE_PLUGIN_VERSION' ) or define( 'CBXUSERONLINE_PLUGIN_VERSION', '2.0.1' );
defined( 'CBXUSERONLINE_PLUGIN_BASE_NAME' ) or define( 'CBXUSERONLINE_PLUGIN_BASE_NAME', plugin_basename( __FILE__ ) );
defined( 'CBXUSERONLINE_PLUGIN_ROOT_PATH' ) or define( 'CBXUSERONLINE_PLUGIN_ROOT_PATH', plugin_dir_path( __FILE__ ) );
defined( 'CBXUSERONLINE_PLUGIN_ROOT_URL' ) or define( 'CBXUSERONLINE_PLUGIN_ROOT_URL', plugin_dir_url( __FILE__ ) );

defined( 'CBXUSERONLINE_WP_MIN_VERSION' ) or define( 'CBXUSERONLINE_WP_MIN_VERSION', '5.3' );
defined( 'CBXUSERONLINE_PHP_MIN_VERSION' ) or define( 'CBXUSERONLINE_PHP_MIN_VERSION', '7.4' );
defined( 'CBXUSERONLINE_PRO_VERSION' ) or define( 'CBXUSERONLINE_PRO_VERSION', '1.1.8' );


define( 'CBXUSERONLINE_COOKIE_NAME', 'cbxuseronline-cookie' );
define( 'CBXUSERONLINE_RAND_MIN', 0 );
define( 'CBXUSERONLINE_RAND_MAX', 999999 );
define( 'CBXUSERONLINE_COOKIE_EXPIRATION_30DAYS', time() + 2592000 ); //Expiration of 30.


/**
 * Checking wp version
 *
 * @param $version
 *
 * @return bool
 */
function cbxuseronline_compatible_wp_version( $version = '' ) {
	if($version == '') $version = CBXUSERONLINE_WP_MIN_VERSION;

	if ( version_compare( $GLOBALS['wp_version'], $version, '<' ) ) {
		return false;
	}

	// Add sanity checks for other version requirements here

	return true;
}//end method cbxuseronline_compatible_wp_version

/**
 * Checking php version
 *
 * @param $version
 *
 * @return bool
 */
function cbxuseronline_compatible_php_version( $version = '' ) {
	if($version == '') $version = CBXUSERONLINE_PHP_MIN_VERSION;

	if ( version_compare( PHP_VERSION, $version, '<' ) ) {
		return false;
	}

	return true;
}//end method cbxuseronline_compatible_php_version

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-cbxuseronline-activator.php
 */
function cbxuseronline_activate() {
	try {
		$wp_version  = CBXUSERONLINE_WP_MIN_VERSION;
		$php_version = CBXUSERONLINE_PHP_MIN_VERSION;

		$activate_ok = true;

		if ( ! cbxuseronline_compatible_wp_version() ) {
			$activate_ok = false;

			deactivate_plugins( plugin_basename( __FILE__ ) );

			/* translators: WordPress version */
			wp_die( sprintf( esc_html__( 'CBX User Online plugin requires WordPress %s or higher!', 'cbxuseronline' ), esc_attr($wp_version) ) ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( ! cbxuseronline_compatible_php_version() ) {
			$activate_ok = false;

			deactivate_plugins( plugin_basename( __FILE__ ) );

			/* translators: PHP version */
			wp_die( sprintf( esc_html__( 'CBX User Online plugin requires PHP %s or higher!', 'cbxuseronline' ), esc_attr($php_version) ) ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if($activate_ok){
			require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnlineHelper.php';
			require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnlineActivator.php';

			CBXUserOnlineActivator::activate();
		}
	}
	catch ( Throwable $e ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			//phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
			error_log( print_r( [
				'message' => $e->getMessage(),
				'file'    => $e->getFile(),
				'line'    => $e->getLine(),
				'trace'   => $e->getTraceAsString(),
			], true ) );
		}


		deactivate_plugins( plugin_basename( __FILE__ ) );

		wp_die(
			sprintf(
				'Activation error: %s',
				esc_html( $e->getMessage() )
			)
		);
	}
}//end function  cbxuseronline_activate

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-cbxuseronline-deactivator.php
 */
function cbxuseronline_deactivate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnlineHelper.php';
	require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnlineDeactivator.php';


	CBXUserOnlineDeactivator::deactivate();
}//end function cbxuseronline_deactivate


register_activation_hook( __FILE__, 'cbxuseronline_activate' );
register_deactivation_hook( __FILE__, 'cbxuseronline_deactivate' );


if(!class_exists('CBXUserOnline', false)){
	require plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnline.php'; //main core plugin file
}

/**
 * Returns the main instance of CBXUserOnline.
 *
 * @since  2.0.0
 */
function cbxuseronline_core() { // phpcs:ignore WordPress.NamingConventions.ValidFunctionName.FunctionNameInvalid
	global $cbxuseronline_core;
	if ( ! isset( $cbxuseronline_core ) ) {
		$cbxuseronline_core = cbxuseronline_run_core();
	}

	return $cbxuseronline_core;
}//end method comfortsmtp_core

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function cbxuseronline_run_core() {
	return CBXUserOnline::instance();
}//end function run_cbxuseronline

$GLOBALS['cbxuseronline'] = cbxuseronline_run_core();
