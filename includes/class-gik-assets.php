<?php
/**
 * Asset registration and loading.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers plugin scripts and styles.
 */
class GamesIKnow_Embed_Assets {
	const FRONTEND_STYLE_HANDLE = 'gamesiknow-embed-style';
	const BLOCK_EDITOR_SCRIPT   = 'gamesiknow-embed-block-editor';
	const BLOCK_EDITOR_STYLE    = 'gamesiknow-embed-block-editor-style';
	const ADMIN_STYLE_HANDLE    = 'gamesiknow-embed-admin';
	const ADMIN_SCRIPT_HANDLE   = 'gamesiknow-embed-admin';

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
		add_action( 'init', array( $this, 'register_assets' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Register shared assets.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style( self::FRONTEND_STYLE_HANDLE, GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/block.css', array(), $this->asset_version( 'assets/block.css' ) );
		wp_register_style( self::BLOCK_EDITOR_STYLE, GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/block-editor.css', array( self::FRONTEND_STYLE_HANDLE ), $this->asset_version( 'assets/block-editor.css' ) );
		wp_register_script( self::BLOCK_EDITOR_SCRIPT, GAMESIKNOW_EMBED_PLUGIN_URL . 'src/block/index.js', array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ), $this->asset_version( 'src/block/index.js' ), true );
		wp_set_script_translations( self::BLOCK_EDITOR_SCRIPT, 'gamesiknow-embed', GAMESIKNOW_EMBED_PLUGIN_DIR . 'languages' );
		wp_register_style( self::ADMIN_STYLE_HANDLE, GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/admin.css', array(), $this->asset_version( 'assets/admin.css' ) );
		wp_register_script( self::ADMIN_SCRIPT_HANDLE, GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/admin.js', array(), $this->asset_version( 'assets/admin.js' ), true );
		$this->localize_block_script();
	}

	/**
	 * Enqueue frontend styles.
	 *
	 * @return void
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style( self::FRONTEND_STYLE_HANDLE );
	}

	/**
	 * Enqueue admin assets on Games I Know pages only.
	 *
	 * @return void
	 */
	public function enqueue_admin_assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || false === strpos( (string) $screen->id, 'gamesiknow' ) ) {
			return;
		}

		wp_enqueue_style( self::FRONTEND_STYLE_HANDLE );
		wp_enqueue_style( self::ADMIN_STYLE_HANDLE );
		wp_enqueue_script( self::ADMIN_SCRIPT_HANDLE );
		wp_localize_script( self::ADMIN_SCRIPT_HANDLE, 'gamesiknowEmbedAdmin', $this->get_admin_script_data() );
	}

	/**
	 * Localize block editor settings.
	 *
	 * @return void
	 */
	private function localize_block_script() {
		$options  = GamesIKnow_Embed_Settings::get_options();
		$defaults = $this->renderer->get_default_attributes();

		wp_localize_script(
			self::BLOCK_EDITOR_SCRIPT,
			'gamesiknowEmbedBlock',
			array(
				'partnerId'       => $options['partner_id'],
				'settingsUrl'     => admin_url( 'admin.php?page=gamesiknow-settings' ),
				'partnerSetupUrl' => GamesIKnow_Embed_Admin::partner_login_url(),
				'defaults'        => $this->block_defaults( $defaults ),
				'options'         => $this->choice_options(),
				'recommendations' => GamesIKnow_Embed_Renderer::get_recommended_sizes(),
				'i18n'            => array(
					'summaryTitle' => __( 'Games I Know embed', 'gamesiknow-embed' ),
				),
			)
		);
	}

	/**
	 * Data for the embed generator script.
	 *
	 * @return array<string,mixed>
	 */
	private function get_admin_script_data() {
		$options  = GamesIKnow_Embed_Settings::get_options();
		$defaults = $this->renderer->get_default_attributes();

		return array(
			'partnerId'       => $options['partner_id'],
			'partnerSetupUrl' => GamesIKnow_Embed_Admin::partner_login_url(),
			'defaults'        => $this->block_defaults( $defaults ),
			'options'         => $this->choice_options(),
			'recommendations' => GamesIKnow_Embed_Renderer::get_recommended_sizes(),
			'i18n'            => array(
				'copiedShortcode' => __( 'Shortcode copied.', 'gamesiknow-embed' ),
				'copyFailed'      => __( 'Copy failed. Select the text and copy it manually.', 'gamesiknow-embed' ),
			),
		);
	}

	/**
	 * Build JS defaults.
	 *
	 * @param array<string,mixed> $defaults Renderer defaults.
	 * @return array<string,mixed>
	 */
	private function block_defaults( $defaults ) {
		return array(
			'game'            => $defaults['game'],
			'width'           => $defaults['width'],
			'height'          => $defaults['height'],
			'maxWidth'        => $defaults['max_width'],
			'align'           => $defaults['align'],
			'theme'           => $defaults['theme'],
			'mode'            => $defaults['mode'],
			'campaignId'      => $defaults['campaign_id'],
			'borderRadius'    => $defaults['border_radius'],
			'shadow'          => $defaults['shadow'],
			'lazy'            => $defaults['lazy'],
			'allowFullscreen' => $defaults['allow_fullscreen'],
		);
	}

	/**
	 * Get select choices for scripts.
	 *
	 * @return array<string,array<string,string>>
	 */
	private function choice_options() {
		return array(
			'games'      => GamesIKnow_Embed_Renderer::get_supported_games(),
			'themes'     => GamesIKnow_Embed_Renderer::get_themes(),
			'modes'      => GamesIKnow_Embed_Renderer::get_modes(),
			'alignments' => GamesIKnow_Embed_Renderer::get_alignments(),
			'shadows'    => GamesIKnow_Embed_Renderer::get_shadows(),
		);
	}

	/**
	 * Asset version.
	 *
	 * @param string $relative_path Relative asset path.
	 * @return string
	 */
	private function asset_version( $relative_path ) {
		$path = GAMESIKNOW_EMBED_PLUGIN_DIR . ltrim( $relative_path, '/' );

		return file_exists( $path ) ? (string) filemtime( $path ) : GAMESIKNOW_EMBED_VERSION;
	}
}
