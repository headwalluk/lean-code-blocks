<?php
/**
 * Plugin Name: Lean Code Blocks
 * Plugin URI: https://headwall-hosting.com/plugins/lean-code-blocks/
 * Description: Syntax highlighting and click-to-copy for the WordPress Code block, with no highlighter running in the browser.
 * Version: 0.2.0
 * Requires at least: 7.2
 * Requires PHP: 8.4
 * Author: Paul Faulkner
 * Author URI: https://headwall-hosting.com/a-web-guys-blog/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lean-code-blocks
 * Domain Path: /languages
 *
 * @package Lean_Code_Blocks
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

define( 'LEAN_CODE_BLOCKS_VERSION', '0.2.0' );
define( 'LEAN_CODE_BLOCKS_FILE', __FILE__ );
define( 'LEAN_CODE_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'LEAN_CODE_BLOCKS_URL', plugin_dir_url( __FILE__ ) );
define( 'LEAN_CODE_BLOCKS_BASENAME', plugin_basename( __FILE__ ) );

require_once LEAN_CODE_BLOCKS_PATH . 'constants.php';
require_once LEAN_CODE_BLOCKS_PATH . 'functions-private.php';

require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-syntax-highlighter.php';
require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-code-block.php';
require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-post-code-blocks.php';
require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-abilities.php';
require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-plugin.php';

// GitHub auto-updates (admin, cron and WP-CLI only, so front-end requests don't load it).
if ( is_admin() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once LEAN_CODE_BLOCKS_PATH . 'includes/class-github-updater.php';
	new Lean_Code_Blocks\Github_Updater( LEAN_CODE_BLOCKS_FILE, Lean_Code_Blocks\UPDATER_GITHUB_REPO, LEAN_CODE_BLOCKS_VERSION, 'lean_code_blocks_updater_enabled' );
}

/**
 * Initialise the plugin.
 *
 * @since 0.1.0
 */
function lean_code_blocks_run(): void {
	$plugin = Lean_Code_Blocks\Plugin::instance();
	$plugin->run();
}
lean_code_blocks_run();
