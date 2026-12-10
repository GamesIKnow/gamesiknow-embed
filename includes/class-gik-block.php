<?php
/**
 * Gutenberg block integration.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Games I Know embed block.
 */
class GamesIKnow_Embed_Block {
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
		add_action( 'init', array( $this, 'register_block' ), 20 );
	}

	/**
	 * Register dynamic block.
	 *
	 * @return void
	 */
	public function register_block() {
		register_block_type(
			GAMESIKNOW_EMBED_PLUGIN_DIR . 'src/block',
			array(
				'render_callback' => array( $this, 'render_block' ),
			)
		);
	}

	/**
	 * Render block output.
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @return string
	 */
	public function render_block( $attributes ) {
		return $this->renderer->render( is_array( $attributes ) ? $attributes : array() );
	}
}
