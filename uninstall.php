<?php
/**
 * Uninstall cleanup for GamesIKnow Embed.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$gamesiknow_options = get_option( 'gamesiknow_settings', array() );

if ( is_array( $gamesiknow_options ) && ! empty( $gamesiknow_options['delete_data_on_uninstall'] ) ) {
	delete_option( 'gamesiknow_settings' );
}
