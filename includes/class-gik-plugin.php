<?php
/**
 * Plugin bootstrap.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Coordinates plugin services.
 */
class GamesIKnow_Embed_Plugin {
	/**
	 * Singleton instance.
	 *
	 * @var GamesIKnow_Embed_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Renderer.
	 *
	 * @var GamesIKnow_Embed_Renderer
	 */
	private $renderer;

	/**
	 * Get plugin instance.
	 *
	 * @return GamesIKnow_Embed_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Seed options on activation.
	 *
	 * @return void
	 */
	public static function activate() {
		$options = get_option( GamesIKnow_Embed_Settings::OPTION_NAME, array() );

		if ( ! is_array( $options ) ) {
			$options = array();
		}

		update_option( GamesIKnow_Embed_Settings::OPTION_NAME, wp_parse_args( $options, GamesIKnow_Embed_Settings::get_default_options() ) );
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		load_plugin_textdomain( 'gamesiknow-embed', false, dirname( GAMESIKNOW_EMBED_PLUGIN_BASENAME ) . '/languages' );

		$this->renderer = new GamesIKnow_Embed_Renderer();
		$settings       = new GamesIKnow_Embed_Settings( $this->renderer );

		new GamesIKnow_Embed_Assets( $this->renderer );
		new GamesIKnow_Embed_Admin( $this->renderer, $settings );
		new GamesIKnow_Embed_Shortcode( $this->renderer );
		new GamesIKnow_Embed_Block( $this->renderer );
	}
}
