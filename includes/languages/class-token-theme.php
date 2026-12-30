<?php
/**
 * Token Theme Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Themes\EscapesWebTheme;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;
use Lean_Code_Blocks\Tempest\Highlight\WebTheme;
use const Lean_Code_Blocks\TOKEN_CLASS_PREFIX;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Wraps each token in a span carrying the plugin's own class.
 *
 * @since 1.0.0
 */
final readonly class Token_Theme implements WebTheme {

	use EscapesWebTheme;

	/**
	 * Open a token's span.
	 *
	 * @param TokenType $token_type Token type.
	 * @return string
	 */
	public function before( TokenType $token_type ): string {
		return sprintf( '<span class="%s">', esc_attr( TOKEN_CLASS_PREFIX . sanitize_html_class( strtolower( $token_type->getValue() ), 'other' ) ) );
	}

	/**
	 * Close a token's span.
	 *
	 * @param TokenType $token_type Token type.
	 * @return string
	 */
	public function after( TokenType $token_type ): string {
		return '</span>';
	}

	/**
	 * The <pre> comes from the block, so the theme adds none.
	 *
	 * @param Highlighter $highlighter The library.
	 * @return string
	 */
	public function preBefore( Highlighter $highlighter ): string {
		return '';
	}

	/**
	 * The <pre> comes from the block, so the theme adds none.
	 *
	 * @param Highlighter $highlighter The library.
	 * @return string
	 */
	public function preAfter( Highlighter $highlighter ): string {
		return '';
	}
}
