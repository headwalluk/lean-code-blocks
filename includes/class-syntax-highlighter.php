<?php
/**
 * Syntax Highlighter Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Highlights code with the bundled library, and checks that the text is unchanged.
 *
 * @since 1.0.0
 */
class Syntax_Highlighter {

	/**
	 * Matches any tag other than the spans Token_Theme writes.
	 */
	private const UNEXPECTED_TAG_PATTERN = '~<(?!/span>|span class="' . TOKEN_CLASS_PREFIX . '[a-z0-9-]+">)~';

	/**
	 * The bundled library; created on first use by get_library().
	 *
	 * @since 1.0.0
	 * @var ?Highlighter
	 */
	private ?Highlighter $library = null;

	/**
	 * Highlight code.
	 *
	 * @since 1.0.0
	 *
	 * @param string $code     Plain code, not HTML.
	 * @param string $language Language name.
	 * @return ?string HTML, or null when the code can't be highlighted faithfully.
	 */
	public function highlight( string $code, string $language ): ?string {
		$result = null;

		try {
			$html = $this->parse( $code, $language );

			if ( $this->is_faithful( $html, $code ) ) {
				$result = $html;
			} else {
				log_error( sprintf( 'Highlighting changed the text of a "%s" sample (md5 %s), so it was left plain.', $language, md5( $code ) ) );
			}
		} catch ( \Throwable $error ) {
			log_error( sprintf( 'Highlighting a "%s" sample (md5 %s) failed, so it was left plain: %s', $language, md5( $code ), $error->getMessage() ) );
		}

		return $result;
	}

	/**
	 * Run the library, treating a JSON body after HTTP headers as JSON.
	 *
	 * @since 1.0.0
	 *
	 * @param string $code     Plain code.
	 * @param string $language Language name.
	 * @return string
	 */
	private function parse( string $code, string $language ): string {
		$library = $this->get_library();

		if ( LANGUAGE_HTTP === $language && 1 === preg_match( '~^(.*?\n[ \t]*\n)(\s*[{\[].*)$~s', $code, $parts ) ) {
			$html = $library->parse( $parts[1], LANGUAGE_HTTP ) . $library->parse( $parts[2], LANGUAGE_JSON );
		} else {
			$html = $library->parse( $code, $language );
		}

		return $html;
	}

	/**
	 * Check that HTML shows exactly the original code and holds only the plugin's own spans.
	 *
	 * @since 1.0.0
	 *
	 * @param string $html Highlighted HTML.
	 * @param string $code Plain code.
	 * @return bool
	 */
	private function is_faithful( string $html, string $code ): bool {
		$text = preg_replace( '~</?span[^>]*>~', '', $html );

		return 0 === preg_match( self::UNEXPECTED_TAG_PATTERN, $html )
			&& is_string( $text )
			&& \WP_HTML_Decoder::decode_text_node( $text ) === $code;
	}

	/**
	 * Get the bundled library, loading it on first use.
	 *
	 * @since 1.0.0
	 * @return Highlighter
	 */
	private function get_library(): Highlighter {
		if ( is_null( $this->library ) ) {
			spl_autoload_register( array( $this, 'load_library_class' ) );

			// These extend library classes, so they can only load after the autoloader is in place.
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-token-theme.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-regex-pattern.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-javascript-language.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-json-language.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-php-language.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-php-parameters-injection.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-php-parameters-language.php';
			require_once LEAN_CODE_BLOCKS_PATH . 'includes/languages/class-shell-language.php';

			$this->library = new Highlighter( new Languages\Token_Theme() );
			$this->library->addLanguage( new Languages\JavaScript_Language() );
			$this->library->addLanguage( new Languages\JSON_Language() );
			$this->library->addLanguage( new Languages\PHP_Language() );
			$this->library->addLanguage( new Languages\Shell_Language() );
		}

		return $this->library;
	}

	/**
	 * Load a class of the bundled library.
	 *
	 * @since 1.0.0
	 *
	 * @param string $class_name Fully-qualified class name.
	 */
	public function load_library_class( string $class_name ): void {
		$library_namespace = __NAMESPACE__ . '\\Tempest\\Highlight\\';

		if ( str_starts_with( $class_name, $library_namespace ) ) {
			$relative_path = str_replace( '\\', '/', substr( $class_name, strlen( $library_namespace ) ) );
			$file_path     = LEAN_CODE_BLOCKS_PATH . 'lib/tempest-highlight/src/' . $relative_path . '.php';

			if ( is_file( $file_path ) ) {
				require_once $file_path;
			}
		}
	}
}
