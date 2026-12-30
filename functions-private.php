<?php
/**
 * Namespaced helpers private to the plugin
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Get the languages that are highlighted and offered in the editor.
 *
 * @since 0.1.0
 *
 * @return array<string,string> Labels, keyed by the name used in the language class.
 */
function get_languages(): array {
	$default_languages = array(
		LANGUAGE_HTTP       => 'HTTP',
		'ini'               => 'INI',
		LANGUAGE_JAVASCRIPT => 'JavaScript',
		LANGUAGE_JSON       => 'JSON',
		LANGUAGE_PHP        => 'PHP',
		LANGUAGE_TEXT       => __( 'Plain text', 'lean-code-blocks' ),
		LANGUAGE_BASH       => _x( 'Shell', 'programming language', 'lean-code-blocks' ),
	);

	/**
	 * Filters the languages that are highlighted and offered in the editor.
	 *
	 * @since 0.1.0
	 *
	 * @param array<string,string> $languages Labels, keyed by the name used in the language class.
	 */
	$filtered_languages = apply_filters( 'lean_code_blocks_languages', $default_languages );

	$languages = array();
	if ( is_array( $filtered_languages ) ) {
		foreach ( $filtered_languages as $language => $label ) {
			if ( is_string( $language ) && is_string( $label ) && '' !== $label ) {
				$languages[ strtolower( $language ) ] = $label;
			}
		}
	} else {
		$languages = $default_languages;
	}

	return $languages;
}

/**
 * Get the main name of a language from a name or alias.
 *
 * @since 0.2.0
 *
 * @param string $language Language name or alias, in any case.
 * @return string
 */
function resolve_language( string $language ): string {
	$language = strtolower( $language );

	return LANGUAGE_ALIASES[ $language ] ?? $language;
}

/**
 * Decode the HTML inside a <code> tag to plain code, with <br> as a line break.
 *
 * @since 0.2.0
 *
 * @param string $code_html HTML inside the <code> tag.
 * @return ?string Plain code, or null when the HTML holds formatting that plain code would lose.
 */
function decode_code_html( string $code_html ): ?string {
	$code         = null;
	$escaped_code = preg_replace( '~<br\s*/?>~i', "\n", $code_html );

	if ( is_string( $escaped_code ) && ! str_contains( $escaped_code, '<' ) ) {
		$code = str_replace( array( "\r\n", "\r" ), "\n", \WP_HTML_Decoder::decode_text_node( $escaped_code ) );
	}

	return $code;
}

/**
 * Get the text of the HTML inside a <code> tag, dropping any formatting, with <br> as a line break.
 *
 * @since 0.2.0
 *
 * @param string $code_html HTML inside the <code> tag.
 * @return string
 */
function get_code_text( string $code_html ): string {
	$text = '';
	$tags = new \WP_HTML_Tag_Processor( $code_html );

	while ( $tags->next_token() ) {
		if ( '#text' === $tags->get_token_type() ) {
			$text .= $tags->get_modifiable_text();
		} elseif ( 'BR' === $tags->get_tag() ) {
			$text .= "\n";
		} else {
			// Other tags and comments hold no text.
			continue;
		}
	}

	return str_replace( array( "\r\n", "\r" ), "\n", $text );
}

/**
 * Log a failure to the PHP error log unconditionally.
 *
 * @since 0.1.0
 *
 * @param string $message The message to log.
 */
function log_error( string $message ): void {
	error_log( PLUGIN_NAME . ' [error]: ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional error logging for highlighting failures.
}
