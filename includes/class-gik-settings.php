<?php
/**
 * Settings API integration.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and renders plugin settings.
 */
class GamesIKnow_Embed_Settings {
	const OPTION_NAME = 'gamesiknow_settings';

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
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Default plugin options.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_default_options() {
		return array(
			'partner_id'               => '',
			'allowed_domain'           => '',
			'default_game'             => 'tic-tac-toe',
			'default_width'            => '500px',
			'default_height'           => 720,
			'default_theme'            => 'default',
			'default_mode'             => 'default',
			'default_border_radius'    => 12,
			'lazy_default'             => 1,
			'fullscreen_default'       => 1,
			'delete_data_on_uninstall' => 0,
		);
	}

	/**
	 * Get saved options merged with defaults.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_options() {
		$options = get_option( self::OPTION_NAME, array() );

		return wp_parse_args( is_array( $options ) ? $options : array(), self::get_default_options() );
	}

	/**
	 * Register settings, sections, and fields.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'gamesiknow_settings',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_options' ),
				'default'           => self::get_default_options(),
			)
		);

		add_settings_section(
			'gamesiknow_settings_general',
			__( 'Plugin Settings', 'gamesiknow-embed' ),
			array( $this, 'render_general_section' ),
			'gamesiknow-settings'
		);

		$this->add_field( 'partner_id', __( 'Partner ID', 'gamesiknow-embed' ), 'render_partner_id_field' );
		$this->add_field( 'lazy_default', __( 'Enable lazy load by default', 'gamesiknow-embed' ), 'render_lazy_default_field' );
		$this->add_field( 'fullscreen_default', __( 'Enable fullscreen by default', 'gamesiknow-embed' ), 'render_fullscreen_default_field' );
		$this->add_field( 'delete_data_on_uninstall', __( 'Delete plugin data on uninstall', 'gamesiknow-embed' ), 'render_delete_data_field' );
	}

	/**
	 * Add a settings field.
	 *
	 * @param string $id Field ID.
	 * @param string $title Field title.
	 * @param string $callback Callback method.
	 * @return void
	 */
	private function add_field( $id, $title, $callback ) {
		add_settings_field(
			'gamesiknow_' . $id,
			$title,
			array( $this, $callback ),
			'gamesiknow-settings',
			'gamesiknow_settings_general'
		);
	}

	/**
	 * Sanitize all option values.
	 *
	 * @param array<string,mixed> $input Raw input.
	 * @return array<string,mixed>
	 */
	public function sanitize_options( $input ) {
		$defaults = self::get_default_options();
		$current  = self::get_options();
		$input    = is_array( $input ) ? wp_unslash( $input ) : array();
		$context  = sanitize_key( (string) ( $input['_save_context'] ?? 'all' ) );

		return array(
			'partner_id'               => 'checkboxes' === $context ? $current['partner_id'] : $this->renderer->sanitize_identifier( $input['partner_id'] ?? '' ),
			'allowed_domain'           => $this->sanitize_allowed_domain( $input['allowed_domain'] ?? $current['allowed_domain'] ?? '' ),
			'default_game'             => $this->validate_enum( $input['default_game'] ?? $current['default_game'] ?? $defaults['default_game'], array_keys( GamesIKnow_Embed_Renderer::get_supported_games() ), $defaults['default_game'] ),
			'default_width'            => $this->renderer->sanitize_css_dimension( $input['default_width'] ?? $current['default_width'] ?? $defaults['default_width'], $defaults['default_width'], false ),
			'default_height'           => $this->renderer->sanitize_integer_range( $input['default_height'] ?? $current['default_height'] ?? $defaults['default_height'], $defaults['default_height'], 240, 2000 ),
			'default_theme'            => $this->validate_enum( $input['default_theme'] ?? $current['default_theme'] ?? $defaults['default_theme'], array_keys( GamesIKnow_Embed_Renderer::get_themes() ), $defaults['default_theme'] ),
			'default_mode'             => $this->validate_enum( $input['default_mode'] ?? $current['default_mode'] ?? $defaults['default_mode'], array_keys( GamesIKnow_Embed_Renderer::get_modes() ), $defaults['default_mode'] ),
			'default_border_radius'    => $this->renderer->sanitize_integer_range( $input['default_border_radius'] ?? $current['default_border_radius'] ?? $defaults['default_border_radius'], $defaults['default_border_radius'], 0, 48 ),
			'lazy_default'             => 'partner_id' === $context ? (int) $current['lazy_default'] : ( empty( $input['lazy_default'] ) ? 0 : 1 ),
			'fullscreen_default'       => 'partner_id' === $context ? (int) $current['fullscreen_default'] : ( empty( $input['fullscreen_default'] ) ? 0 : 1 ),
			'delete_data_on_uninstall' => 'partner_id' === $context ? (int) $current['delete_data_on_uninstall'] : ( empty( $input['delete_data_on_uninstall'] ) ? 0 : 1 ),
		);
	}

	/**
	 * Render section description.
	 *
	 * @return void
	 */
	public function render_general_section() {
		echo '<p>' . esc_html__( 'Save your Games I Know account details and the frontend embed behavior used when an individual embed does not override it.', 'gamesiknow-embed' ) . '</p>';
	}

	/**
	 * Render partner ID field.
	 *
	 * @return void
	 */
	public function render_partner_id_field() {
		$options = self::get_options();
		printf(
			'<div class="gamesiknow-partner-input-row"><input id="gamesiknow-partner-id-input" type="text" class="regular-text" name="%1$s[partner_id]" value="%2$s" autocomplete="off" placeholder="partner_gamesiknow" /> <a class="button button-secondary" href="%3$s" target="_blank" rel="noopener noreferrer">%4$s</a> <button type="submit" class="button button-primary gamesiknow-partner-save-button" data-gik-save-context="partner_id">%5$s</button></div>',
			esc_attr( self::OPTION_NAME ),
			esc_attr( $options['partner_id'] ),
			esc_url( GamesIKnow_Embed_Admin::partner_login_url() ),
			esc_html__( 'Get Partner ID', 'gamesiknow-embed' ),
			esc_html__( 'Save Partner ID', 'gamesiknow-embed' )
		);
		echo '<p class="description">' . esc_html__( 'Required. Paste your Games I Know Partner ID here, then save. Games will not load without it. After you click Get Partner ID, sign in and copy it from the Install tab in your partner dashboard.', 'gamesiknow-embed' ) . '</p>';
	}

	/**
	 * Render lazy loading field.
	 *
	 * @return void
	 */
	public function render_lazy_default_field() {
		$this->render_checkbox_field( 'lazy_default', __( 'Load frontend games lazily by default.', 'gamesiknow-embed' ) );
	}

	/**
	 * Render fullscreen field.
	 *
	 * @return void
	 */
	public function render_fullscreen_default_field() {
		$this->render_checkbox_field( 'fullscreen_default', __( 'Allow embedded games to enter fullscreen by default.', 'gamesiknow-embed' ) );
	}

	/**
	 * Render uninstall cleanup field.
	 *
	 * @return void
	 */
	public function render_delete_data_field() {
		$this->render_checkbox_field( 'delete_data_on_uninstall', __( 'Delete GamesIKnow Embed settings when the plugin is uninstalled.', 'gamesiknow-embed' ) );
	}

	/**
	 * Render a checkbox field.
	 *
	 * @param string $key Option key.
	 * @param string $label Checkbox label.
	 * @return void
	 */
	private function render_checkbox_field( $key, $label ) {
		$options = self::get_options();
		printf(
			'<label><input type="checkbox" name="%1$s[%2$s]" value="1"%3$s data-gik-autosave="1" /> %4$s</label>',
			esc_attr( self::OPTION_NAME ),
			esc_attr( $key ),
			checked( ! empty( $options[ $key ] ), true, false ),
			esc_html( $label )
		);
	}

	/**
	 * Validate a settings enum.
	 *
	 * @param mixed    $value Value.
	 * @param string[] $allowed Allowed values.
	 * @param string   $default Fallback.
	 * @return string
	 */
	private function validate_enum( $value, $allowed, $default ) {
		$value = sanitize_key( (string) $value );

		return in_array( $value, $allowed, true ) ? $value : $default;
	}

	/**
	 * Sanitize a public domain name.
	 *
	 * @param mixed $value Raw domain.
	 * @return string
	 */
	private function sanitize_allowed_domain( $value ) {
		$value = strtolower( trim( sanitize_text_field( (string) $value ) ) );
		$value = preg_replace( '#^https?://#', '', $value );
		$value = preg_replace( '#/.*$#', '', (string) $value );
		$value = preg_replace( '/:\d+$/', '', (string) $value );
		$value = trim( (string) $value, ". \t\n\r\0\x0B" );

		if ( '' === $value ) {
			return '';
		}

		if ( preg_match( '/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', $value ) ) {
			return $value;
		}

		return '';
	}
}
