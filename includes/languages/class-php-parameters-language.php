<?php
/**
 * PHP Parameters Language Class
 *
 * @package Lean_Code_Blocks
 * @since 0.2.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\TypeForVariablePattern;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * The parameters of a PHP function: everything in PHP, plus the type before each variable.
 *
 * @since 0.2.0
 */
final class PHP_Parameters_Language extends PHP_Language {

	/**
	 * Get the language's name.
	 *
	 * @return string
	 */
	public function getName(): string {
		return 'php-parameters';
	}

	/**
	 * Get the patterns.
	 *
	 * @return array
	 */
	public function getPatterns(): array {
		return array(
			...parent::getPatterns(),
			new TypeForVariablePattern(),
		);
	}

	/**
	 * Get the injection for function parameters. None here: these are the parameters.
	 *
	 * @return array
	 */
	protected function get_parameters_injections(): array {
		return array();
	}
}
