<?php
/**
 * Code Block Class
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Highlights the core Code block and loads the assets it needs.
 *
 * @since 0.1.0
 */
class Code_Block {

	/**
	 * Splits a rendered block into its opening tags, code and closing tags.
	 */
	private const BLOCK_PATTERN = '~^(\s*<pre\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>\s*<code\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)(.*)(</code>\s*</pre>\s*)$~s';

	/**
	 * Register the front-end style and script.
	 *
	 * @since 0.1.0
	 */
	public function register_assets(): void {
		wp_enqueue_block_style(
			CODE_BLOCK_NAME,
			array(
				'handle' => HANDLE_STYLE,
				'src'    => LEAN_CODE_BLOCKS_URL . 'assets/css/code-block.css',
				'path'   => LEAN_CODE_BLOCKS_PATH . 'assets/css/code-block.css',
				'ver'    => LEAN_CODE_BLOCKS_VERSION,
			)
		);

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
				'copied' => __( 'Copied', 'lean-code-blocks' ),
				'failed' => __( 'Copying failed. Select the code and copy it instead.', 'lean-code-blocks' ),
			)
		);
	}

	/**
	 * Load the language control in the block editor.
	 *
	 * @since 0.1.0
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
				'label'       => __( 'Language', 'lean-code-blocks' ),
				'notSet'      => __( 'Not set', 'lean-code-blocks' ),
			)
		);
	}

	/**
	 * Highlight a rendered Code block and add the hooks for its style and copy button.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $block_content The block's HTML.
	 * @return mixed
	 */
	public function render( mixed $block_content ): mixed {
		$result = $block_content;

		if ( is_string( $block_content ) && ! is_feed() && 1 === preg_match( self::BLOCK_PATTERN, $block_content, $parts ) ) {
			list( , $opening_tags, $code_html, $closing_tags ) = $parts;

			$requested_language = $this->find_language( $opening_tags );
			$language           = LANGUAGE_ALIASES[ $requested_language ] ?? $requested_language;

			if ( LANGUAGE_TEXT !== $language && array_key_exists( $language, get_languages() ) ) {
				$code_html = $this->highlight_html( $code_html, $language );
			}

			$result = $this->add_classes( $opening_tags, $requested_language ) . $code_html . $closing_tags;

			wp_enqueue_script( HANDLE_COPY_SCRIPT );
		}

		return $result;
	}

	/**
	 * Find the language named in the class of the <pre> or <code> tag.
	 *
	 * @since 0.1.0
	 *
	 * @param string $opening_tags The block's opening tags.
	 * @return string Lower-case language name, or an empty string.
	 */
	private function find_language( string $opening_tags ): string {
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
	 * @since 0.1.0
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
	 * @since 0.1.0
	 *
	 * @param string $code_html HTML inside the <code> tag.
	 * @param string $language  Language name.
	 * @return string
	 */
	private function highlight_html( string $code_html, string $language ): string {
		$result       = $code_html;
		$escaped_code = preg_replace( '~<br\s*/?>~i', "\n", $code_html );

		// Any other tag is formatting added in the editor, which highlighting would lose.
		if ( is_string( $escaped_code ) && '' !== trim( $escaped_code ) && ! str_contains( $escaped_code, '<' ) ) {
			$code             = str_replace( array( "\r\n", "\r" ), "\n", \WP_HTML_Decoder::decode_text_node( $escaped_code ) );
			$highlighted_html = Plugin::instance()->get_highlighter()->highlight( $code, $language );

			if ( ! is_null( $highlighted_html ) ) {
				// do_shortcode() runs after blocks are rendered, so a bare "[" could start a shortcode.
				$result = str_replace( '[', '&#91;', $highlighted_html );
			}
		}

		return $result;
	}
}
