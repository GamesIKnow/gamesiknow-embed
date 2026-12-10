<?php
/**
 * Shared embed renderer.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validates embed attributes and returns iframe markup.
 */
class GamesIKnow_Embed_Renderer {
	const BASE_EMBED_URL = 'https://gamesiknow.com/embed/%s/frame/';

	/**
	 * Supported games.
	 *
	 * @return array<string,string>
	 */
	public static function get_supported_games() {
		return array(
			'tic-tac-toe'   => __( 'Tic-Tac-Toe', 'gamesiknow-embed' ),
			'four-in-a-row' => __( 'Four-in-a-Row', 'gamesiknow-embed' ),
			'bingo'         => __( 'Bingo', 'gamesiknow-embed' ),
			'i-know'        => __( 'I Know', 'gamesiknow-embed' ),
			'sudoku'        => __( 'Sudoku', 'gamesiknow-embed' ),
		);
	}

	/**
	 * Check whether a game slug is supported.
	 *
	 * @param mixed $game Game slug.
	 * @return bool
	 */
	public function is_supported_game( $game ) {
		$game = sanitize_key( (string) $game );

		return isset( self::get_supported_games()[ $game ] );
	}

	/**
	 * Check raw attributes for an explicitly invalid game.
	 *
	 * @param mixed $attributes Raw attributes.
	 * @return bool
	 */
	public function has_invalid_game_attribute( $attributes ) {
		if ( ! is_array( $attributes ) || ! array_key_exists( 'game', $attributes ) ) {
			return false;
		}

		$game = trim( (string) $attributes['game'] );

		if ( '' === $game ) {
			return false;
		}

		return ! $this->is_supported_game( $game );
	}

	/**
	 * Render a safe invalid-game message.
	 *
	 * @param mixed $game Raw game slug.
	 * @return string
	 */
	public function render_invalid_game_error( $game ) {
		$game = sanitize_text_field( (string) $game );
		$message = sprintf(
			/* translators: %s: invalid game slug. */
			__( 'Games I Know embed error: "%s" is not a supported game. Use tic-tac-toe, four-in-a-row, bingo, i-know, or sudoku.', 'gamesiknow-embed' ),
			$game
		);

		return '<div class="gamesiknow-embed-error" role="alert">' . esc_html( $message ) . '</div>';
	}

	/**
	 * Supported themes.
	 *
	 * @return array<string,string>
	 */
	public static function get_themes() {
		return array(
			'default' => __( 'Default', 'gamesiknow-embed' ),
			'auto'    => __( 'Auto', 'gamesiknow-embed' ),
			'light'   => __( 'Light', 'gamesiknow-embed' ),
			'dark'    => __( 'Dark', 'gamesiknow-embed' ),
		);
	}

	/**
	 * Supported modes.
	 *
	 * @return array<string,string>
	 */
	public static function get_modes() {
		return array(
			'default' => __( 'Default', 'gamesiknow-embed' ),
			'ai'      => __( 'AI', 'gamesiknow-embed' ),
			'pvp'     => __( 'Player vs Player', 'gamesiknow-embed' ),
		);
	}

	/**
	 * Supported alignments.
	 *
	 * @return array<string,string>
	 */
	public static function get_alignments() {
		return array(
			'none'   => __( 'None', 'gamesiknow-embed' ),
			'left'   => __( 'Left', 'gamesiknow-embed' ),
			'center' => __( 'Center', 'gamesiknow-embed' ),
			'wide'   => __( 'Wide', 'gamesiknow-embed' ),
			'full'   => __( 'Full', 'gamesiknow-embed' ),
		);
	}

	/**
	 * Supported shadows.
	 *
	 * @return array<string,string>
	 */
	public static function get_shadows() {
		return array(
			'none' => __( 'None', 'gamesiknow-embed' ),
			'soft' => __( 'Soft', 'gamesiknow-embed' ),
			'card' => __( 'Card', 'gamesiknow-embed' ),
		);
	}

	/**
	 * Recommended embed sizes by game.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function get_recommended_sizes() {
		return array(
			'tic-tac-toe'   => array(
				'width'  => '500px',
				'height' => 720,
				'label'  => __( 'Recommended: 500px wide by 720px tall.', 'gamesiknow-embed' ),
			),
			'four-in-a-row' => array(
				'width'  => '480px',
				'height' => 620,
				'label'  => __( 'Recommended: 480px wide by 620px tall.', 'gamesiknow-embed' ),
			),
			'bingo'         => array(
				'width'  => '480px',
				'height' => 720,
				'label'  => __( 'Recommended: 480px wide by 720px tall.', 'gamesiknow-embed' ),
			),
			'i-know'        => array(
				'width'  => '480px',
				'height' => 820,
				'label'  => __( 'Recommended: 480px wide by 820px tall.', 'gamesiknow-embed' ),
			),
			'sudoku'        => array(
				'width'  => '420px',
				'height' => 720,
				'label'  => __( 'Recommended: 420px wide by 720px tall.', 'gamesiknow-embed' ),
			),
		);
	}

	/**
	 * Get the default display size for a game.
	 *
	 * @param string $game Game slug.
	 * @return array{width:string,height:int}
	 */
	public static function get_default_size_for_game( $game ) {
		$sizes = self::get_recommended_sizes();
		$game  = sanitize_key( (string) $game );

		if ( isset( $sizes[ $game ] ) ) {
			return array(
				'width'  => (string) $sizes[ $game ]['width'],
				'height' => absint( $sizes[ $game ]['height'] ),
			);
		}

		return array(
			'width'  => '500px',
			'height' => 720,
		);
	}

	/**
	 * Get default renderer attributes.
	 *
	 * @return array<string,mixed>
	 */
	public function get_default_attributes() {
		$options = GamesIKnow_Embed_Settings::get_options();

		return array(
			'game'             => $options['default_game'],
			'partner_id'       => $options['partner_id'],
			'width'            => $options['default_width'],
			'height'           => (int) $options['default_height'],
			'max_width'        => '',
			'align'            => 'none',
			'theme'            => $options['default_theme'],
			'mode'             => $options['default_mode'],
			'campaign_id'      => '',
			'border_radius'    => (int) $options['default_border_radius'],
			'shadow'           => 'none',
			'lazy'             => (bool) $options['lazy_default'],
			'allow_fullscreen' => (bool) $options['fullscreen_default'],
			'class_name'       => '',
		);
	}

	/**
	 * Normalize block or shortcode attributes.
	 *
	 * @param array<string,mixed> $attributes Raw attributes.
	 * @return array<string,mixed>
	 */
	public function normalize_attributes( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : array();
		$attributes = $this->map_attribute_names( $attributes );
		$defaults   = $this->get_default_attributes();
		$game       = $this->validate_enum( $attributes['game'] ?? $defaults['game'], array_keys( self::get_supported_games() ), $defaults['game'] );
		$game_size  = self::get_default_size_for_game( $game );

		if ( ! array_key_exists( 'width', $attributes ) || '' === trim( (string) $attributes['width'] ) ) {
			$defaults['width'] = $game_size['width'];
		}

		if ( ! array_key_exists( 'height', $attributes ) || '' === trim( (string) $attributes['height'] ) ) {
			$defaults['height'] = $game_size['height'];
		}

		$attributes = array_intersect_key( wp_parse_args( $attributes, $defaults ), $defaults );

		$attributes['game']             = $game;
		$attributes['partner_id']       = $this->sanitize_identifier( $attributes['partner_id'] );
		$attributes['width']            = $this->sanitize_css_dimension( $attributes['width'], $defaults['width'], false );
		$attributes['height']           = $this->sanitize_height( $attributes['height'], $defaults['height'] );
		$attributes['max_width']        = $this->sanitize_css_dimension( $attributes['max_width'], '', true );
		$attributes['align']            = $this->validate_enum( $attributes['align'], array_keys( self::get_alignments() ), $defaults['align'] );
		$attributes['theme']            = $this->validate_enum( $attributes['theme'], array_keys( self::get_themes() ), $defaults['theme'] );
		$attributes['mode']             = $this->validate_enum( $attributes['mode'], array_keys( self::get_modes() ), $defaults['mode'] );
		$attributes['campaign_id']      = $this->sanitize_identifier( $attributes['campaign_id'] );
		$attributes['border_radius']    = $this->sanitize_integer_range( $attributes['border_radius'], $defaults['border_radius'], 0, 48 );
		$attributes['shadow']           = $this->validate_enum( $attributes['shadow'], array_keys( self::get_shadows() ), $defaults['shadow'] );
		$attributes['lazy']             = $this->normalize_bool( $attributes['lazy'], $defaults['lazy'] );
		$attributes['allow_fullscreen'] = $this->normalize_bool( $attributes['allow_fullscreen'], $defaults['allow_fullscreen'] );
		$attributes['class_name']       = $this->sanitize_class_list( $attributes['class_name'] );

		return $attributes;
	}

	/**
	 * Build the embed URL from normalized attributes.
	 *
	 * @param array<string,mixed> $attributes Raw or normalized attributes.
	 * @return string
	 */
	public function build_iframe_url( $attributes ) {
		$attributes = $this->normalize_attributes( $attributes );
		$url        = sprintf( self::BASE_EMBED_URL, rawurlencode( $attributes['game'] ) );
		$params     = array(
			'source' => 'wordpress',
			'theme'  => $attributes['theme'],
			'mode'   => $attributes['mode'],
		);

		if ( '' !== $attributes['partner_id'] ) {
			$params['partnerId'] = $attributes['partner_id'];
		}

		if ( '' !== $attributes['campaign_id'] ) {
			$params['campaignId'] = $attributes['campaign_id'];
		}

		return add_query_arg( $params, $url );
	}

	/**
	 * Render a complete responsive embed wrapper.
	 *
	 * @param array<string,mixed> $attributes Raw attributes.
	 * @return string
	 */
	public function render( $attributes = array() ) {
		if ( $this->has_invalid_game_attribute( $attributes ) ) {
			return $this->render_invalid_game_error( $attributes['game'] );
		}

		$attributes      = $this->normalize_attributes( $attributes );
		$wrapper_classes = $this->get_wrapper_classes( $attributes );
		$wrapper_style   = $this->get_wrapper_style( $attributes );

		$html  = '<div class="' . esc_attr( implode( ' ', $wrapper_classes ) ) . '"';
		$html .= '' !== $wrapper_style ? ' style="' . esc_attr( $wrapper_style ) . '"' : '';
		$html .= '>';
		$html .= $this->render_iframe( $attributes );
		$html .= '</div>';

		return $html;
	}

	/**
	 * Render iframe-only markup for admin copy helpers.
	 *
	 * @param array<string,mixed> $attributes Raw attributes.
	 * @return string
	 */
	public function render_iframe( $attributes = array() ) {
		if ( $this->has_invalid_game_attribute( $attributes ) ) {
			return $this->render_invalid_game_error( $attributes['game'] );
		}

		$attributes = $this->normalize_attributes( $attributes );
		$url        = $this->build_iframe_url( $attributes );
		$title      = __( 'Games I Know game', 'gamesiknow-embed' );

		$iframe_attributes = array(
			'class'          => 'gamesiknow-embed-iframe',
			'src'            => $url,
			'title'          => $title,
			'width'          => '100%',
			'height'         => (string) absint( $attributes['height'] ),
			'frameborder'    => '0',
			'loading'        => 'lazy',
			'allow'          => 'fullscreen',
			'allowfullscreen' => 'allowfullscreen',
			'referrerpolicy' => 'no-referrer-when-downgrade',
		);

		$html = '<iframe';
		foreach ( $iframe_attributes as $name => $value ) {
			$escaped_value = 'src' === $name ? esc_url( $value ) : esc_attr( $value );
			$html         .= ' ' . esc_attr( $name ) . '="' . $escaped_value . '"';
		}
		$html .= '></iframe>';

		return $html;
	}

	/**
	 * Convert block camelCase names to renderer snake_case names.
	 *
	 * @param array<string,mixed> $attributes Attributes.
	 * @return array<string,mixed>
	 */
	private function map_attribute_names( $attributes ) {
		$map = array(
			'partnerId'       => 'partner_id',
			'maxWidth'        => 'max_width',
			'campaignId'      => 'campaign_id',
			'borderRadius'    => 'border_radius',
			'allowFullscreen' => 'allow_fullscreen',
			'className'       => 'class_name',
		);

		foreach ( $map as $from => $to ) {
			if ( array_key_exists( $from, $attributes ) && ! array_key_exists( $to, $attributes ) ) {
				$attributes[ $to ] = $attributes[ $from ];
			}
		}

		return $attributes;
	}

	/**
	 * Get wrapper classes.
	 *
	 * @param array<string,mixed> $attributes Normalized attributes.
	 * @return string[]
	 */
	private function get_wrapper_classes( $attributes ) {
		$classes = array(
			'gamesiknow-embed-wrapper',
			'gamesiknow-embed-align-' . $attributes['align'],
			'gamesiknow-embed-shadow-' . $attributes['shadow'],
		);

		if ( in_array( $attributes['align'], array( 'left', 'center', 'wide', 'full' ), true ) ) {
			$classes[] = 'align' . $attributes['align'];
		}

		if ( '' !== $attributes['class_name'] ) {
			$classes = array_merge( $classes, explode( ' ', $attributes['class_name'] ) );
		}

		return array_values( array_filter( array_map( 'sanitize_html_class', $classes ) ) );
	}

	/**
	 * Get safe wrapper style declarations.
	 *
	 * @param array<string,mixed> $attributes Normalized attributes.
	 * @return string
	 */
	private function get_wrapper_style( $attributes ) {
		$style = array();

		if ( 'full' === $attributes['align'] ) {
			$style[] = 'width:100%';
			$style[] = 'max-width:none';
		} elseif ( '' !== $attributes['width'] ) {
			$style[] = 'width:' . $attributes['width'];
		}

		if ( '' !== $attributes['max_width'] && 'full' !== $attributes['align'] ) {
			$style[] = 'max-width:' . $attributes['max_width'];
		}

		if ( 'center' === $attributes['align'] || 'wide' === $attributes['align'] ) {
			$style[] = 'margin-left:auto';
			$style[] = 'margin-right:auto';
		}

		$style[] = '--gamesiknow-embed-radius:' . absint( $attributes['border_radius'] ) . 'px';

		return implode( ';', $style );
	}

	/**
	 * Validate an enum value.
	 *
	 * @param mixed    $value Value.
	 * @param string[] $allowed Allowed values.
	 * @param string   $default Fallback value.
	 * @return string
	 */
	private function validate_enum( $value, $allowed, $default ) {
		$value = sanitize_key( (string) $value );

		return in_array( $value, $allowed, true ) ? $value : $default;
	}

	/**
	 * Sanitize partner and campaign IDs.
	 *
	 * @param mixed $value Value.
	 * @return string
	 */
	public function sanitize_identifier( $value ) {
		$value = sanitize_text_field( (string) $value );
		$value = preg_replace( '/[^A-Za-z0-9_.:-]/', '', $value );

		return substr( (string) $value, 0, 128 );
	}

	/**
	 * Sanitize a CSS dimension used in controlled style attributes.
	 *
	 * @param mixed  $value Value.
	 * @param string $default Fallback.
	 * @param bool   $allow_empty Whether empty is allowed.
	 * @return string
	 */
	public function sanitize_css_dimension( $value, $default, $allow_empty ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return $allow_empty ? '' : $default;
		}

		if ( is_numeric( $value ) ) {
			$value .= 'px';
		}

		if ( preg_match( '/^\d{1,4}(\.\d{1,2})?(px|%|rem|em|vw|vh)$/', $value ) ) {
			return $value;
		}

		return $default;
	}

	/**
	 * Sanitize iframe height.
	 *
	 * @param mixed $value Value.
	 * @param int   $default Fallback.
	 * @return int
	 */
	private function sanitize_height( $value, $default ) {
		$value = is_numeric( $value ) ? (int) $value : (int) preg_replace( '/[^0-9]/', '', (string) $value );

		return $this->sanitize_integer_range( $value, $default, 240, 2000 );
	}

	/**
	 * Sanitize an integer range.
	 *
	 * @param mixed $value Value.
	 * @param int   $default Fallback.
	 * @param int   $min Minimum.
	 * @param int   $max Maximum.
	 * @return int
	 */
	public function sanitize_integer_range( $value, $default, $min, $max ) {
		if ( ! is_numeric( $value ) ) {
			return (int) $default;
		}

		$value = absint( $value );

		if ( $value < $min || $value > $max ) {
			return (int) $default;
		}

		return $value;
	}

	/**
	 * Normalize boolean-like values from shortcode strings or block attributes.
	 *
	 * @param mixed $value Value.
	 * @param bool  $default Fallback.
	 * @return bool
	 */
	private function normalize_bool( $value, $default ) {
		if ( is_bool( $value ) ) {
			return $value;
		}

		if ( is_numeric( $value ) ) {
			return (bool) (int) $value;
		}

		$value = strtolower( trim( (string) $value ) );

		if ( in_array( $value, array( 'true', 'yes', 'on' ), true ) ) {
			return true;
		}

		if ( in_array( $value, array( 'false', 'no', 'off' ), true ) ) {
			return false;
		}

		return (bool) $default;
	}

	/**
	 * Sanitize a space-separated class list.
	 *
	 * @param mixed $value Value.
	 * @return string
	 */
	private function sanitize_class_list( $value ) {
		$classes = preg_split( '/\s+/', (string) $value );
		$classes = array_filter( array_map( 'sanitize_html_class', (array) $classes ) );

		return implode( ' ', $classes );
	}
}
