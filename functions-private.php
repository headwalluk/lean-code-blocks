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
 * Log a failure to the PHP error log unconditionally.
 *
 * @since 0.1.0
 *
 * @param string $message The message to log.
 */
function log_error( string $message ): void {
	error_log( PLUGIN_NAME . ' [error]: ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional error logging for highlighting failures.
}
