<?php
/**
 * Main Plugin Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Main Plugin Class.
 *
 * @since 1.0.0
 */
class Plugin {

	/**
	 * Single instance of the class.
	 *
	 * @since 1.0.0
	 * @var ?Plugin
	 */
	private static ?Plugin $instance = null;

	/**
	 * Code block handling; created on first use by get_code_block().
	 *
	 * @since 1.0.0
	 * @var ?Code_Block
	 */
	private ?Code_Block $code_block = null;

	/**
	 * Highlighter; created on first use by get_highlighter().
	 *
	 * @since 1.0.0
	 * @var ?Syntax_Highlighter
	 */
	private ?Syntax_Highlighter $highlighter = null;

	/**
	 * Code blocks in post content; created on first use by get_post_code_blocks().
	 *
	 * @since 1.0.0
	 * @var ?Post_Code_Blocks
	 */
	private ?Post_Code_Blocks $post_code_blocks = null;

	/**
	 * Abilities; created on first use by get_abilities().
	 *
	 * @since 1.0.0
	 * @var ?Abilities
	 */
	private ?Abilities $abilities = null;

	/**
	 * Get single instance of the class.
	 *
	 * @since 1.0.0
	 * @return Plugin
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Get the Code block handler, creating it on first use.
	 *
	 * @since 1.0.0
	 * @return Code_Block
	 */
	public function get_code_block(): Code_Block {
		if ( is_null( $this->code_block ) ) {
			$this->code_block = new Code_Block();
		}

		return $this->code_block;
	}

	/**
	 * Get the highlighter, creating it on first use.
	 *
	 * @since 1.0.0
	 * @return Syntax_Highlighter
	 */
	public function get_highlighter(): Syntax_Highlighter {
		if ( is_null( $this->highlighter ) ) {
			$this->highlighter = new Syntax_Highlighter();
		}

		return $this->highlighter;
	}

	/**
	 * Get the reader and editor of Code blocks in post content, creating it on first use.
	 *
	 * @since 1.0.0
	 * @return Post_Code_Blocks
	 */
	public function get_post_code_blocks(): Post_Code_Blocks {
		if ( is_null( $this->post_code_blocks ) ) {
			$this->post_code_blocks = new Post_Code_Blocks();
		}

		return $this->post_code_blocks;
	}

	/**
	 * Get the abilities, creating them on first use.
	 *
	 * @since 1.0.0
	 * @return Abilities
	 */
	public function get_abilities(): Abilities {
		if ( is_null( $this->abilities ) ) {
			$this->abilities = new Abilities();
		}

		return $this->abilities;
	}

	/**
	 * Initialise hooks.
	 *
	 * @since 1.0.0
	 */
	public function run(): void {
		$code_block = $this->get_code_block();
		$abilities  = $this->get_abilities();

		add_action( 'init', array( $this, 'load_textdomain' ) );

		// Front end: assets that load only with a Code block, and the block's output.
		add_action( 'init', array( $code_block, 'register_assets' ) );
		add_filter( 'render_block_' . CODE_BLOCK_NAME, array( $code_block, 'render' ) );

		// Editor: the language control.
		add_action( 'enqueue_block_editor_assets', array( $code_block, 'enqueue_editor_assets' ) );

		// Abilities API: language queries and changes for AI agents and other tools.
		add_action( 'wp_abilities_api_categories_init', array( $abilities, 'register_category' ) );
		add_action( 'wp_abilities_api_init', array( $abilities, 'register_abilities' ) );
	}

	/**
	 * Load translations bundled in the plugin's languages/ directory.
	 *
	 * @since 1.0.0
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain( 'lean-code-blocks', false, dirname( LEAN_CODE_BLOCKS_BASENAME ) . '/languages' );
	}
}
