<?php

/**
 * Fired when the plugin is uninstalled.
 *
 *
 * @link       http://codeboxr.com
 * @since      1.0.0
 *
 * @package    cbxuseronline
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * The code that runs during plugin uninstall.
 */
function cbxuseronline_uninstall() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUseronlineSetting.php';
	require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUserOnlineHelper.php';
	require_once plugin_dir_path( __FILE__ ) . 'includes/CBXUseronlineUninstall.php';


	CBXUseronlineUninstall::uninstall();
}//end function uninstall_cbxuseronline

if ( ! defined( 'CBXUSERONLINE_PLUGIN_NAME' ) ) {
	cbxuseronline_uninstall();
}