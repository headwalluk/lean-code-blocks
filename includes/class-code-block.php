<?php
/**
 * Code Block Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Highlights the core Code block and loads the assets it needs.
 *
 * @since 1.0.0
 */
class Code_Block {

	/**
	 * Splits a rendered block into its opening tags, code and closing tags.
	 */
	private const BLOCK_PATTERN = '~^(\s*<pre\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>\s*<code\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)(.*)(</code>\s*</pre>\s*)$~s';

	/**
	 * Register the front-end style and script.
	 *
	 * @since 1.0.0
	 */
	public function register_assets(): void {
		wp_register_style( HANDLE_STYLE, LEAN_CODE_BLOCKS_URL . 'assets/css/code-block.css', array(), LEAN_CODE_BLOCKS_VERSION );
		// The path lets WordPress print a small stylesheet inline.
		wp_style_add_data( HANDLE_STYLE, 'path', LEAN_CODE_BLOCKS_PATH . 'assets/css/code-block.css' );

		wp_register_script(
			HANDLE_COPY_SCRIPT,
			LEAN_CODE_BLOCKS_URL . 'assets/js/copy-button.js',
			array(),
			LEAN_CODE_BLOCKS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			HANDLE_COPY_SCRIPT,
			'leanCodeBlocksCopy',
			array(
				'copy'   => __( 'Copy code', 'lean-code-blocks' ),
				'copied' => _x( 'Copied', 'message: the code has been copied to the clipboard', 'lean-code-blocks' ),
				'failed' => __( 'Copying failed. Select the code and copy it instead.', 'lean-code-blocks' ),
			)
		);
	}

	/**
	 * Load the language control in the block editor.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_editor_assets(): void {
		wp_enqueue_script(
			HANDLE_EDITOR_SCRIPT,
			LEAN_CODE_BLOCKS_URL . 'assets/js/editor.js',
			array( 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-element', 'wp-hooks' ),
			LEAN_CODE_BLOCKS_VERSION,
			array( 'in_footer' => true )
		);

		$languages = array();
		foreach ( get_languages() as $language => $label ) {
			$languages[] = array(
				'value' => $language,
				'label' => $label,
			);
		}

		wp_localize_script(
			HANDLE_EDITOR_SCRIPT,
			'leanCodeBlocksEditor',
			array(
				'blockName'   => CODE_BLOCK_NAME,
				'classPrefix' => LANGUAGE_CLASS_PREFIX,
				'languages'   => $languages,
				'aliases'     => LANGUAGE_ALIASES,
				'panelTitle'  => __( 'Syntax highlighting', 'lean-code-blocks' ),
				'label'       => _x( 'Language', 'programming language of a code sample', 'lean-code-blocks' ),
				'notSet'      => __( 'Not set', 'lean-code-blocks' ),
			)
		);
	}

	/**
	 * Highlight a rendered Code block and add the hooks for its style and copy button.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $block_content The block's HTML.
	 * @return mixed
	 */
	public function render( mixed $block_content ): mixed {
		$result = $block_content;
		$parts  = is_string( $block_content ) ? $this->split_html( $block_content ) : null;

		if ( ! is_null( $parts ) ) {
			list( $opening_tags, $code_html, $closing_tags ) = $parts;

			if ( ! is_feed() ) {
				$requested_language = $this->find_language( $opening_tags );
				$language           = resolve_language( $requested_language );

				if ( LANGUAGE_TEXT !== $language && array_key_exists( $language, get_languages() ) ) {
					$code_html = $this->highlight_html( $code_html, $language );
				}

				$opening_tags = $this->add_classes( $opening_tags, $requested_language );

				wp_enqueue_style( HANDLE_STYLE );
				wp_enqueue_script( HANDLE_COPY_SCRIPT );
			}

			// do_shortcode() runs after blocks are rendered, so a bare "[" could start a shortcode.
			$result = $opening_tags . str_replace( '[', '&#91;', $code_html ) . $closing_tags;
		}

		return $result;
	}

	/**
	 * Split a Code block's HTML into its opening tags, the HTML of its code, and its closing tags.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_html The block's HTML.
	 * @return ?array{0:string,1:string,2:string} Null when it isn't the HTML of a Code block.
	 */
	public function split_html( string $block_html ): ?array {
		return 1 === preg_match( self::BLOCK_PATTERN, $block_html, $matches ) ? array_slice( $matches, 1 ) : null;
	}

	/**
	 * Find the language named in the class of the <pre> or <code> tag.
	 *
	 * @since 1.0.0
	 *
	 * @param string $opening_tags The block's opening tags.
	 * @return string Lower-case language name, or an empty string.
	 */
	public function find_language( string $opening_tags ): string {
		$language = '';
		$tags     = new \WP_HTML_Tag_Processor( $opening_tags );

		while ( '' === $language && $tags->next_tag() ) {
			$class_names = $tags->get_attribute( 'class' );
			if ( is_string( $class_names ) && 1 === preg_match( '~(?:^|\s)' . LANGUAGE_CLASS_PREFIX . '(\S+)~i', $class_names, $matches ) ) {
				$language = strtolower( $matches[1] );
			}
		}

		return $language;
	}

	/**
	 * Add the plugin's class to the <pre> and the language class to the <code>.
	 *
	 * @since 1.0.0
	 *
	 * @param string $opening_tags The block's opening tags.
	 * @param string $language     Language name, or an empty string.
	 * @return string
	 */
	private function add_classes( string $opening_tags, string $language ): string {
		$tags = new \WP_HTML_Tag_Processor( $opening_tags );

		if ( $tags->next_tag( 'pre' ) ) {
			$tags->add_class( BLOCK_CLASS );
		}

		if ( '' !== $language && $tags->next_tag( 'code' ) ) {
			$tags->add_class( LANGUAGE_CLASS_PREFIX . $language );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Highlight the HTML inside a <code> tag, returning it unchanged when that isn't safe.
	 *
	 * @since 1.0.0
	 *
	 * @param string $code_html HTML inside the <code> tag.
	 * @param string $language  Language name.
	 * @return string
	 */
	private function highlight_html( string $code_html, string $language ): string {
		$result = $code_html;
		$code   = decode_code_html( $code_html );

		if ( ! is_null( $code ) && '' !== trim( $code ) ) {
			$result = Plugin::instance()->get_highlighter()->highlight( $code, $language ) ?? $code_html;
		}

		return $result;
	}
}
