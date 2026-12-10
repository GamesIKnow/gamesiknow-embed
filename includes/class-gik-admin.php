<?php
/**
 * Admin menu and pages.
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders Games I Know admin pages.
 */
class GamesIKnow_Embed_Admin {
	const MENU_SLUG      = 'gamesiknow';
	const GENERATOR_SLUG = 'gamesiknow-embed-generator';
	const SETTINGS_SLUG  = 'gamesiknow-settings';
	const HELP_SLUG      = 'gamesiknow-help';

	/**
	 * Renderer instance.
	 *
	 * @var GamesIKnow_Embed_Renderer
	 */
	private $renderer;

	/**
	 * Settings instance.
	 *
	 * @var GamesIKnow_Embed_Settings
	 */
	private $settings;

	/**
	 * Constructor.
	 *
	 * @param GamesIKnow_Embed_Renderer $renderer Renderer.
	 * @param GamesIKnow_Embed_Settings $settings Settings.
	 */
	public function __construct( GamesIKnow_Embed_Renderer $renderer, GamesIKnow_Embed_Settings $settings ) {
		$this->renderer = $renderer;
		$this->settings = $settings;
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_filter( 'plugin_action_links_' . GAMESIKNOW_EMBED_PLUGIN_BASENAME, array( $this, 'add_plugin_action_links' ) );
	}

	/**
	 * Partner login URL.
	 *
	 * @return string
	 */
	public static function partner_login_url() {
		return add_query_arg(
			array(
				'next'         => '/partners/dashboard/install/',
				'utm_source'   => 'wordpress',
				'utm_medium'   => 'plugin',
				'utm_campaign' => 'partner_id_setup',
			),
			'https://gamesiknow.com/partners/login/'
		);
	}

	/**
	 * Embed documentation URL.
	 *
	 * @return string
	 */
	public static function docs_url() {
		return 'https://gamesiknow.com/embed/docs/';
	}

	/**
	 * Register admin menu pages.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_menu_page( __( 'GamesIKnow Embed', 'gamesiknow-embed' ), __('Games I Know', 'gamesiknow-embed' ), 'manage_options', self::SETTINGS_SLUG, array( $this, 'render_settings_page' ), 'dashicons-games', 56 );
		add_submenu_page( self::SETTINGS_SLUG, __( 'GamesIKnow Embed', 'gamesiknow-embed' ), __( 'Settings', 'gamesiknow-embed' ), 'manage_options', self::SETTINGS_SLUG, array( $this, 'render_settings_page' ) );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Shortcode Builder', 'gamesiknow-embed' ), __( 'Shortcode Builder', 'gamesiknow-embed' ), 'manage_options', self::GENERATOR_SLUG, array( $this, 'render_generator_page' ) );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Help / Docs', 'gamesiknow-embed' ), __( 'Help / Docs', 'gamesiknow-embed' ), 'manage_options', self::HELP_SLUG, array( $this, 'render_help_page' ) );
	}

	/**
	 * Add settings link to the Plugins screen.
	 *
	 * @param string[] $links Plugin action links.
	 * @return string[]
	 */
	public function add_plugin_action_links( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) ),
				esc_html__( 'Settings', 'gamesiknow-embed' )
			)
		);

		return $links;
	}

	/**
	 * Render dashboard page.
	 *
	 * @return void
	 */
	public function render_dashboard_page() {
		$this->ensure_permission();
		$options        = GamesIKnow_Embed_Settings::get_options();
		$games          = GamesIKnow_Embed_Renderer::get_supported_games();
		$themes         = GamesIKnow_Embed_Renderer::get_themes();
		$has_partner_id = '' !== $options['partner_id'];
		?>
		<div class="wrap gamesiknow-admin">
			<?php $this->render_brand_header( __( 'GamesIKnow Embed', 'gamesiknow-embed' ), __( 'Add browser games to WordPress with a block, shortcode, and guided embed generator.', 'gamesiknow-embed' ), $has_partner_id ); ?>
			<div class="gamesiknow-dashboard-grid">
				<div class="gamesiknow-card gamesiknow-status-card <?php echo esc_attr( $has_partner_id ? 'is-connected' : 'needs-setup' ); ?>">
					<h2><?php echo esc_html__( 'Connection Status', 'gamesiknow-embed' ); ?></h2>
					<p class="gamesiknow-status-pill"><?php echo esc_html( $has_partner_id ? __( 'Ready', 'gamesiknow-embed' ) : __( 'Partner ID missing', 'gamesiknow-embed' ) ); ?></p>
					<p><?php echo esc_html( $has_partner_id ? __( 'Your embeds will include your saved Partner ID.', 'gamesiknow-embed' ) : __( 'Add your Partner ID in Games I Know Settings to connect embeds on this site with your Games I Know account.', 'gamesiknow-embed' ) ); ?></p>
					<?php if ( ! $has_partner_id ) : ?>
						<div class="gamesiknow-status-actions">
							<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) ); ?>"><?php echo esc_html__( 'Add Partner ID in Settings', 'gamesiknow-embed' ); ?></a>
							<a class="button" href="<?php echo esc_url( self::partner_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Get Partner ID', 'gamesiknow-embed' ); ?></a>
						</div>
					<?php endif; ?>
				</div>
				<div class="gamesiknow-card">
					<h2><?php echo esc_html__( 'Saved Defaults', 'gamesiknow-embed' ); ?></h2>
					<dl class="gamesiknow-definition-list">
						<dt><?php echo esc_html__( 'Partner ID', 'gamesiknow-embed' ); ?></dt>
						<dd><?php echo esc_html( $this->mask_partner_id( $options['partner_id'] ) ); ?></dd>
						<dt><?php echo esc_html__( 'Default game', 'gamesiknow-embed' ); ?></dt>
						<dd><?php echo esc_html( $games[ $options['default_game'] ] ?? $options['default_game'] ); ?></dd>
						<dt><?php echo esc_html__( 'Default theme', 'gamesiknow-embed' ); ?></dt>
						<dd><?php echo esc_html( $themes[ $options['default_theme'] ] ?? $options['default_theme'] ); ?></dd>
						<dt><?php echo esc_html__( 'Default size', 'gamesiknow-embed' ); ?></dt>
						<dd><?php echo esc_html( sprintf( '%1$s x %2$dpx', $options['default_width'], absint( $options['default_height'] ) ) ); ?></dd>
					</dl>
				</div>
			</div>
			<div class="gamesiknow-card">
				<h2><?php echo esc_html__( 'Quick Actions', 'gamesiknow-embed' ); ?></h2>
				<div class="gamesiknow-action-row">
					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::GENERATOR_SLUG ) ); ?>"><?php echo esc_html__( 'Create Embed', 'gamesiknow-embed' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) ); ?>"><?php echo esc_html__( 'Open Settings', 'gamesiknow-embed' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::HELP_SLUG ) ); ?>"><?php echo esc_html__( 'View Docs', 'gamesiknow-embed' ); ?></a>
					<a class="button" href="<?php echo esc_url( self::partner_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Open Partner Login', 'gamesiknow-embed' ); ?></a>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render embed generator page.
	 *
	 * @return void
	 */
	public function render_generator_page() {
		$this->ensure_permission();
		$defaults       = $this->renderer->get_default_attributes();
		$options        = GamesIKnow_Embed_Settings::get_options();
		$shortcode      = $this->build_shortcode( $defaults, true );
		$has_partner_id = '' !== $options['partner_id'];
		?>
		<div class="wrap gamesiknow-admin">
			<?php $this->render_brand_header( __( 'Shortcode Builder', 'gamesiknow-embed' ), __( 'Choose your default embed options, then copy the shortcode into any public page.', 'gamesiknow-embed' ), $has_partner_id ); ?>
			<?php if ( ! $has_partner_id ) : ?>
				<?php $this->render_partner_notice(); ?>
			<?php endif; ?>
			<div class="gamesiknow-generator-layout">
				<form id="gamesiknow-embed-generator-form" class="gamesiknow-card gamesiknow-generator-form">
					<?php wp_nonce_field( 'gamesiknow_embed_generator', 'gamesiknow_embed_generator_nonce' ); ?>
					<h2><?php echo esc_html__( 'Embed Options', 'gamesiknow-embed' ); ?></h2>
					<p class="gamesiknow-card-description"><?php echo esc_html__( 'Start with the recommended size, then tweak the layout to match your page.', 'gamesiknow-embed' ); ?></p>
					<?php $this->render_generator_fields( $defaults ); ?>
				</form>
				<div class="gamesiknow-generator-output">
					<div class="gamesiknow-card gamesiknow-shortcode-card gamesiknow-generator-shortcode-card">
						<h2><?php echo esc_html__( 'Shortcode', 'gamesiknow-embed' ); ?></h2>
						<p class="gamesiknow-card-description"><?php echo esc_html__( 'Use this in posts, pages, widgets, and templates that run shortcodes.', 'gamesiknow-embed' ); ?></p>
						<input id="gamesiknow-generated-shortcode" class="large-text code gamesiknow-shortcode-field" type="text" readonly value="<?php echo esc_attr( $shortcode ); ?>" />
						<button type="button" class="button button-primary gamesiknow-copy-button" data-copy-target="gamesiknow-generated-shortcode"><?php echo esc_html__( 'Copy shortcode', 'gamesiknow-embed' ); ?></button>
						<span id="gamesiknow-shortcode-copy-status" class="gamesiknow-copy-status" role="status" aria-live="polite"></span>
					</div>
					<?php $this->render_recommended_sizes_card(); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		$this->ensure_permission();
		$options        = GamesIKnow_Embed_Settings::get_options();
		$has_partner_id = '' !== $options['partner_id'];
		?>
		<div class="wrap gamesiknow-admin gamesiknow-settings-page">
			<?php $this->render_brand_header( __( 'GamesIKnow Embed', 'gamesiknow-embed' ), __( 'Connect your Games I Know account and choose the frontend behavior for public embeds.', 'gamesiknow-embed' ), $has_partner_id ); ?>
			<div class="gamesiknow-settings-layout">
				<div class="gamesiknow-settings-main">
					<?php if ( ! $has_partner_id ) : ?>
						<?php $this->render_partner_notice(); ?>
					<?php endif; ?>
					<form method="post" action="options.php" class="gamesiknow-card gamesiknow-settings-form">
						<div class="gamesiknow-card-header gamesiknow-settings-card-header">
							<div>
								<h2><?php echo esc_html__( 'Plugin Settings', 'gamesiknow-embed' ); ?></h2>
								<p class="gamesiknow-card-description"><?php echo esc_html__( 'Connect your account and control frontend embed behavior.', 'gamesiknow-embed' ); ?></p>
							</div>
						</div>
						<?php settings_fields( 'gamesiknow_settings' ); ?>
						<input id="gamesiknow-settings-save-context" type="hidden" name="<?php echo esc_attr( GamesIKnow_Embed_Settings::OPTION_NAME ); ?>[_save_context]" value="partner_id" />
						<?php do_settings_sections( 'gamesiknow-settings' ); ?>
					</form>
				</div>
				<aside class="gamesiknow-settings-sidebar" aria-label="<?php echo esc_attr__( 'Partner ID setup', 'gamesiknow-embed' ); ?>">
					<div class="gamesiknow-card gamesiknow-partner-card <?php echo esc_attr( $has_partner_id ? 'is-connected' : 'needs-setup' ); ?>">
						<img class="gamesiknow-card-logo" src="<?php echo esc_url( GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/logo-gik.png' ); ?>" alt="" />
						<h2><?php echo esc_html__( 'Get Your Partner ID', 'gamesiknow-embed' ); ?></h2>
						<p><?php echo esc_html__( 'A Partner ID connects embeds on this site to your Games I Know account. Getting one takes a minute.', 'gamesiknow-embed' ); ?></p>
						<ol class="gamesiknow-setup-list">
							<li><?php echo esc_html__( 'Open the Games I Know partner login page.', 'gamesiknow-embed' ); ?></li>
							<li><?php echo esc_html__( 'Sign in or create your partner account.', 'gamesiknow-embed' ); ?></li>
							<li><?php echo esc_html__( 'Copy your Partner ID from the Install tab in your partner dashboard.', 'gamesiknow-embed' ); ?></li>
							<li><?php echo esc_html__( 'Paste it into the Partner ID field and save.', 'gamesiknow-embed' ); ?></li>
						</ol>
						<div class="gamesiknow-action-row gamesiknow-action-row-stacked">
							<a class="button button-primary button-hero" href="<?php echo esc_url( self::partner_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Get Partner ID', 'gamesiknow-embed' ); ?></a>
							<a class="button" href="<?php echo esc_url( self::docs_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'View Setup Docs', 'gamesiknow-embed' ); ?></a>
						</div>
					</div>
				</aside>
			</div>
		</div>
		<?php
	}

	/**
	 * Render help page.
	 *
	 * @return void
	 */
	public function render_help_page() {
		$this->ensure_permission();
		$disclosure = "This plugin embeds browser games hosted by Games I Know. When a game is displayed, the visitor's browser loads iframe content from https://gamesiknow.com. A Partner ID may be included in the iframe URL to associate the embed with the website owner. The plugin does not store gameplay data inside WordPress.";
		?>
		<div class="wrap gamesiknow-admin gamesiknow-help">
			<?php $this->render_brand_header( __( 'Games I Know Help / Docs', 'gamesiknow-embed' ), __( 'Short examples and setup notes for blocks, shortcodes, and external service usage.', 'gamesiknow-embed' ), '' !== GamesIKnow_Embed_Settings::get_options()['partner_id'] ); ?>
			<div class="gamesiknow-card"><h2><?php echo esc_html__( 'Use the Block', 'gamesiknow-embed' ); ?></h2><p><?php echo esc_html__( 'In the block editor, add the Games I Know Game block. Choose a game, theme, mode, layout, and display options from the block sidebar.', 'gamesiknow-embed' ); ?></p></div>
			<div class="gamesiknow-card"><h2><?php echo esc_html__( 'Use the Shortcode', 'gamesiknow-embed' ); ?></h2><pre><code><?php echo esc_html( '[gamesiknow game="four-in-a-row"]' ); ?></code></pre><pre><code><?php echo esc_html( '[gamesiknow game="tic-tac-toe" height="720" theme="dark" mode="ai"]' ); ?></code></pre><pre><code><?php echo esc_html( '[gamesiknow game="bingo" width="480px" height="720" campaign_id="summer-campaign"]' ); ?></code></pre></div>
			<div class="gamesiknow-card"><h2><?php echo esc_html__( 'External Service Usage', 'gamesiknow-embed' ); ?></h2><p><?php echo esc_html( $disclosure ); ?></p><p><a href="<?php echo esc_url( self::docs_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'GamesIKnow Embed Docs', 'gamesiknow-embed' ); ?></a></p></div>
			<div class="gamesiknow-card">
				<h2><?php echo esc_html__( 'Enjoying the plugin?', 'gamesiknow-embed' ); ?></h2>
				<p><?php echo esc_html__( 'If Embed Browser Games by Games I Know helped you add games to your site, a quick five-star review on WordPress.org helps other publishers find it.', 'gamesiknow-embed' ); ?></p>
				<p><a class="button button-secondary" href="<?php echo esc_url( 'https://wordpress.org/support/plugin/gamesiknow-embed/reviews/#new-post' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Leave a review', 'gamesiknow-embed' ); ?></a></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render shared brand header.
	 *
	 * @param string $title Page title.
	 * @param string $description Page description.
	 * @param bool   $has_partner_id Whether Partner ID is set.
	 * @return void
	 */
	private function render_brand_header( $title, $description, $has_partner_id ) {
		?>
		<div class="gamesiknow-brand-hero">
			<div class="gamesiknow-brand-hero-bg" aria-hidden="true"></div>
			<div class="gamesiknow-brand-hero-content">
				<div class="gamesiknow-brand-lockup">
					<img class="gamesiknow-brand-logo" src="<?php echo esc_url( GAMESIKNOW_EMBED_PLUGIN_URL . 'assets/logo-gik.png' ); ?>" alt="" />
					<div><h1><?php echo esc_html( $title ); ?></h1><p><?php echo esc_html( $description ); ?></p></div>
				</div>
				<div class="gamesiknow-brand-actions">
					<span class="gamesiknow-connection-pill <?php echo esc_attr( $has_partner_id ? 'is-connected' : 'needs-setup' ); ?>"><?php echo esc_html( $has_partner_id ? __( 'Partner connected', 'gamesiknow-embed' ) : __( 'Partner ID needed', 'gamesiknow-embed' ) ); ?></span>
					<a class="button button-primary" href="<?php echo esc_url( self::partner_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Get Partner ID', 'gamesiknow-embed' ); ?></a>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Partner ID notice.
	 *
	 * @return void
	 */
	private function render_partner_notice() {
		?>
		<div class="gamesiknow-partner-alert" role="status">
			<div class="gamesiknow-partner-alert-icon" aria-hidden="true">
				<span class="dashicons dashicons-warning"></span>
			</div>
			<div class="gamesiknow-partner-alert-content">
				<h2><?php echo esc_html__( 'Partner ID missing', 'gamesiknow-embed' ); ?></h2>
				<p><?php echo esc_html__( 'Games will not load until you add a Partner ID from your Games I Know partner account and save it here.', 'gamesiknow-embed' ); ?></p>
			</div>
			<a class="button button-primary" href="<?php echo esc_url( self::partner_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Get Partner ID', 'gamesiknow-embed' ); ?></a>
		</div>
		<?php
	}

	/**
	 * Render recommended embed sizes.
	 *
	 * @return void
	 */
	private function render_recommended_sizes_card() {
		$games = GamesIKnow_Embed_Renderer::get_supported_games();
		?>
		<div class="gamesiknow-card gamesiknow-size-card">
			<h2><?php echo esc_html__( 'Recommended Sizes', 'gamesiknow-embed' ); ?></h2>
			<ul class="gamesiknow-size-list">
				<?php foreach ( GamesIKnow_Embed_Renderer::get_recommended_sizes() as $game => $size ) : ?>
					<li><span><?php echo esc_html( $games[ $game ] ?? $game ); ?></span><strong><?php echo esc_html( sprintf( '%1$s x %2$dpx', $size['width'], absint( $size['height'] ) ) ); ?></strong></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Render generator form fields.
	 *
	 * @param array<string,mixed> $defaults Default attributes.
	 * @return void
	 */
	private function render_generator_fields( $defaults ) {
		?>
		<div class="gamesiknow-field-grid">
			<?php
			$this->render_select_control( 'game', __( 'Game', 'gamesiknow-embed' ), GamesIKnow_Embed_Renderer::get_supported_games(), $defaults['game'], $this->get_recommended_size_label( $defaults['game'] ), 'gamesiknow-recommended-size' );
			$this->render_text_control( 'width', __( 'Width', 'gamesiknow-embed' ), $defaults['width'], '500px', __( 'The generator updates this to the selected game default size.', 'gamesiknow-embed' ) );
			$this->render_number_control( 'height', __( 'Height', 'gamesiknow-embed' ), $defaults['height'], 240, 2000, __( 'The frontend embed height in pixels. Match the selected game recommendation when possible.', 'gamesiknow-embed' ) );
			$this->render_text_control( 'max_width', __( 'Max width', 'gamesiknow-embed' ), $defaults['max_width'], '720px', __( 'Optional. Keeps a responsive embed from stretching too wide.', 'gamesiknow-embed' ) );
			$this->render_select_control( 'align', __( 'Alignment', 'gamesiknow-embed' ), GamesIKnow_Embed_Renderer::get_alignments(), $defaults['align'], __( 'Center is usually best for posts. Wide and full depend on theme support.', 'gamesiknow-embed' ) );
			$this->render_select_control( 'theme', __( 'Theme', 'gamesiknow-embed' ), GamesIKnow_Embed_Renderer::get_themes(), $defaults['theme'], __( 'Auto follows the visitor browser preference when supported by the game.', 'gamesiknow-embed' ) );
			$this->render_select_control( 'mode', __( 'Mode', 'gamesiknow-embed' ), GamesIKnow_Embed_Renderer::get_modes(), $defaults['mode'], __( 'Choose AI for solo play or Player vs Player for shared play.', 'gamesiknow-embed' ) );
			$this->render_text_control( 'campaign_id', __( 'Campaign ID', 'gamesiknow-embed' ), $defaults['campaign_id'], 'summer-campaign', __( 'Optional label for tracking where this embed is used.', 'gamesiknow-embed' ) );
			$this->render_number_control( 'border_radius', __( 'Border radius', 'gamesiknow-embed' ), $defaults['border_radius'], 0, 48, __( 'Use 0 for square corners or up to 48 for a softer frame.', 'gamesiknow-embed' ) );
			$this->render_select_control( 'shadow', __( 'Shadow', 'gamesiknow-embed' ), GamesIKnow_Embed_Renderer::get_shadows(), $defaults['shadow'], __( 'Card shadow gives the embed a stronger framed look.', 'gamesiknow-embed' ) );
			$this->render_checkbox_control( 'lazy', __( 'Lazy load frontend game', 'gamesiknow-embed' ), $defaults['lazy'], __( 'Wait to load the game until it is close to the visitor viewport.', 'gamesiknow-embed' ) );
			$this->render_checkbox_control( 'allow_fullscreen', __( 'Allow fullscreen', 'gamesiknow-embed' ), $defaults['allow_fullscreen'], __( 'Lets visitors expand the game when their browser supports it.', 'gamesiknow-embed' ) );
			?>
		</div>
		<?php
	}

	/**
	 * Render select control.
	 */
	private function render_select_control( $id, $label, $choices, $value, $help = '', $help_id = '' ) {
		$help_id     = '' !== $help_id ? $help_id : 'gamesiknow-field-' . $id . '-help';
		$describedby = '' !== $help ? ' aria-describedby="' . esc_attr( $help_id ) . '"' : '';
		printf( '<label class="gamesiknow-field" for="gamesiknow-field-%1$s"><span>%2$s</span><select id="gamesiknow-field-%1$s" name="%1$s" data-gik-field="%1$s"%3$s>', esc_attr( $id ), esc_html( $label ), $describedby ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		foreach ( $choices as $choice_value => $choice_label ) {
			printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $choice_value ), selected( $value, $choice_value, false ), esc_html( $choice_label ) );
		}
		echo '</select>';
		$this->render_field_help( $help, $help_id );
		echo '</label>';
	}

	/**
	 * Render text control.
	 */
	private function render_text_control( $id, $label, $value, $placeholder, $help = '' ) {
		$help_id = 'gamesiknow-field-' . $id . '-help';
		printf( '<label class="gamesiknow-field" for="gamesiknow-field-%1$s"><span>%2$s</span><input id="gamesiknow-field-%1$s" type="text" name="%1$s" data-gik-field="%1$s" value="%3$s" placeholder="%4$s" aria-describedby="%5$s" />', esc_attr( $id ), esc_html( $label ), esc_attr( $value ), esc_attr( $placeholder ), esc_attr( $help_id ) );
		$this->render_field_help( $help, $help_id );
		echo '</label>';
	}

	/**
	 * Render number control.
	 */
	private function render_number_control( $id, $label, $value, $min, $max, $help = '' ) {
		$help_id = 'gamesiknow-field-' . $id . '-help';
		printf( '<label class="gamesiknow-field" for="gamesiknow-field-%1$s"><span>%2$s</span><input id="gamesiknow-field-%1$s" type="number" min="%4$d" max="%5$d" step="1" name="%1$s" data-gik-field="%1$s" value="%3$d" aria-describedby="%6$s" />', esc_attr( $id ), esc_html( $label ), absint( $value ), absint( $min ), absint( $max ), esc_attr( $help_id ) );
		$this->render_field_help( $help, $help_id );
		echo '</label>';
	}

	/**
	 * Render checkbox control.
	 */
	private function render_checkbox_control( $id, $label, $checked, $help = '' ) {
		$help_id = 'gamesiknow-field-' . $id . '-help';
		printf( '<label class="gamesiknow-field gamesiknow-checkbox-field" for="gamesiknow-field-%1$s"><input id="gamesiknow-field-%1$s" type="checkbox" name="%1$s" data-gik-field="%1$s" value="1"%3$s aria-describedby="%4$s" /> <span>%2$s</span>', esc_attr( $id ), esc_html( $label ), checked( (bool) $checked, true, false ), esc_attr( $help_id ) );
		$this->render_field_help( $help, $help_id );
		echo '</label>';
	}

	/**
	 * Render field help.
	 */
	private function render_field_help( $help, $help_id = '' ) {
		if ( '' === $help ) {
			return;
		}
		$id_attribute = '' !== $help_id ? ' id="' . esc_attr( $help_id ) . '"' : '';
		printf( '<span%1$s class="gamesiknow-field-help">%2$s</span>', $id_attribute, esc_html( $help ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Get recommended size text for a game.
	 */
	private function get_recommended_size_label( $game ) {
		$sizes = GamesIKnow_Embed_Renderer::get_recommended_sizes();
		return isset( $sizes[ $game ]['label'] ) ? $sizes[ $game ]['label'] : __( 'Recommended size varies by game.', 'gamesiknow-embed' );
	}

	/**
	 * Build shortcode from attributes.
	 */
	private function build_shortcode( $attributes, $include_game = false ) {
		$attributes = $this->renderer->normalize_attributes( $attributes );
		$defaults   = $this->renderer->get_default_attributes();
		$game_size  = GamesIKnow_Embed_Renderer::get_default_size_for_game( $attributes['game'] );
		$pairs      = array();
		foreach ( $attributes as $key => $value ) {
			if ( ! ( $include_game && 'game' === $key ) ) {
				if ( 'width' === $key && $game_size['width'] === $value ) {
					continue;
				}
				if ( 'height' === $key && $game_size['height'] === (int) $value ) {
					continue;
				}
				if ( 'partner_id' === $key || 'class_name' === $key || ( array_key_exists( $key, $defaults ) && $defaults[ $key ] === $value ) ) {
					continue;
				}
			}
			$pairs[] = sprintf( '%s="%s"', $key, str_replace( '"', '', is_bool( $value ) ? ( $value ? 'true' : 'false' ) : (string) $value ) );
		}
		return empty( $pairs ) ? '[gamesiknow]' : '[gamesiknow ' . implode( ' ', $pairs ) . ']';
	}

	/**
	 * Mask a Partner ID.
	 */
	private function mask_partner_id( $partner_id ) {
		$partner_id = (string) $partner_id;
		if ( '' === $partner_id ) {
			return __( 'Not set', 'gamesiknow-embed' );
		}
		if ( strlen( $partner_id ) <= 6 ) {
			return str_repeat( '*', strlen( $partner_id ) );
		}
		return substr( $partner_id, 0, 3 ) . str_repeat( '*', max( 3, strlen( $partner_id ) - 6 ) ) . substr( $partner_id, -3 );
	}

	/**
	 * Ensure current user can access admin pages.
	 *
	 * @return void
	 */
	private function ensure_permission() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'gamesiknow-embed' ) );
		}
	}
}
