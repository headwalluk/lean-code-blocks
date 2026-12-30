<?php
/**
 * Main Plugin Class
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Main Plugin Class.
 *
 * @since 0.1.0
 */
class Plugin {

	/**
	 * Single instance of the class.
	 *
	 * @since 0.1.0
	 * @var ?Plugin
	 */
	private static ?Plugin $instance = null;

	/**
	 * Code block handling; created on first use by get_code_block().
	 *
	 * @since 0.1.0
	 * @var ?Code_Block
	 */
	private ?Code_Block $code_block = null;

	/**
	 * Highlighter; created on first use by get_highlighter().
	 *
	 * @since 0.1.0
	 * @var ?Syntax_Highlighter
	 */
	private ?Syntax_Highlighter $highlighter = null;

	/**
	 * Get single instance of the class.
	 *
	 * @since 0.1.0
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
	 * @since 0.1.0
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
	 * @since 0.1.0
	 * @return Syntax_Highlighter
	 */
	public function get_highlighter(): Syntax_Highlighter {
		if ( is_null( $this->highlighter ) ) {
			$this->highlighter = new Syntax_Highlighter();
		}

		return $this->highlighter;
	}

	/**
	 * Initialise hooks.
	 *
	 * @since 0.1.0
	 */
	public function run(): void {
		$code_block = $this->get_code_block();

		add_action( 'init', array( $this, 'load_textdomain' ) );

		// Front end: assets that load only with a Code block, and the block's output.
		add_action( 'init', array( $code_block, 'register_assets' ) );
		add_filter( 'render_block_' . CODE_BLOCK_NAME, array( $code_block, 'render' ) );

		// Editor: the language control.
		add_action( 'enqueue_block_editor_assets', array( $code_block, 'enqueue_editor_assets' ) );
	}

	/**
	 * Load translations bundled in the plugin's languages/ directory.
	 *
	 * @since 0.1.0
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain( 'lean-code-blocks', false, dirname( LEAN_CODE_BLOCKS_BASENAME ) . '/languages' );
	}
}
