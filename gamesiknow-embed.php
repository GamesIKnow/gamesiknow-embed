<?php
/**
 * Plugin Name: Embed Browser Games by Games I Know
 * Plugin URI: https://gamesiknow.com/embed/wordpress-game-widget/
 * Description: Embed browser games in WordPress with a Gutenberg block, shortcode, and responsive game widget—no coding required.
 * Version: 1.0.1
 * Author: Games I Know
 * Author URI: https://gamesiknow.com/about/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: gamesiknow-embed
 * Domain Path: /languages
 *
 * @package GamesIKnow_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GAMESIKNOW_EMBED_VERSION', '1.0.1' );
define( 'GAMESIKNOW_EMBED_PLUGIN_FILE', __FILE__ );
define( 'GAMESIKNOW_EMBED_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'GAMESIKNOW_EMBED_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GAMESIKNOW_EMBED_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-renderer.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-settings.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-assets.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-admin.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-shortcode.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-block.php';
require_once GAMESIKNOW_EMBED_PLUGIN_DIR . 'includes/class-gik-plugin.php';

register_activation_hook( __FILE__, array( 'GamesIKnow_Embed_Plugin', 'activate' ) );

add_action(
	'plugins_loaded',
	static function () {
		GamesIKnow_Embed_Plugin::instance();
	}
);
