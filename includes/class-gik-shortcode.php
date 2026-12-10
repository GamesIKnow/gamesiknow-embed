<?php
/**
 * Shortcode integration.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the [gamesiknow] shortcode.
 */
class GamesIKnow_Embed_Shortcode {
	/**
	 * Renderer instance.
	 *
	 * @var GamesIKnow_Embed_Renderer
	 */
	private $renderer;

	/**
	 * Constructor.
	 *
	 * @param GamesIKnow_Embed_Renderer $renderer Renderer.
	 */
	public function __construct( GamesIKnow_Embed_Renderer $renderer ) {
		$this->renderer = $renderer;
		add_shortcode( 'gamesiknow', array( $this, 'render_shortcode' ) );
	}

	/**
	 * Render shortcode output.
	 *
	 * @param array<string,mixed>|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'game'             => null,
				'partner_id'       => null,
				'width'            => null,
				'height'           => null,
				'max_width'        => null,
				'align'            => null,
				'theme'            => null,
				'mode'             => null,
				'campaign_id'      => null,
				'border_radius'    => null,
				'shadow'           => null,
				'lazy'             => null,
				'allow_fullscreen' => null,
				'class_name'       => null,
			),
			is_array( $atts ) ? $atts : array(),
			'gamesiknow'
		);

		$atts = array_filter(
			$atts,
			static function ( $value ) {
				return null !== $value;
			}
		);

		return $this->renderer->render( $atts );
	}
}
