<?php
/**
 * Uninstall handler for Chris TDL Snowfall.
 *
 * Removes plugin options from the database when the plugin is deleted.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'chris_tdl_snowfall_enabled' );
delete_option( 'chris_tdl_snowfall_flake_count' );
delete_option( 'chris_tdl_snowfall_speed' );
delete_option( 'chris_tdl_snowfall_reduced_motion' );
