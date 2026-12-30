<?php
/**
 * PHP Parameters Injection Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpFunctionParametersInjection;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Finds function parameters as the library does, but highlights them with our own language.
 *
 * @since 1.0.0
 */
final readonly class PHP_Parameters_Injection implements Injection {

	use IsInjection;

	/**
	 * Get the regular expression.
	 *
	 * @return string
	 */
	public function getPattern(): string {
		return ( new PhpFunctionParametersInjection() )->getPattern();
	}

	/**
	 * Highlight the parameters.
	 *
	 * @param string      $content     The parameters.
	 * @param Highlighter $highlighter The library.
	 * @return string
	 */
	public function parseContent( string $content, Highlighter $highlighter ): string {
		return Escape::injection( $highlighter->parse( $content, new PHP_Parameters_Language() ) );
	}
}
