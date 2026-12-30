<?php
/**
 * PHP Language Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpFunctionParametersInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\PhpLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * The library's PHP, plus the parts it leaves plain.
 *
 * @since 1.0.0
 */
class PHP_Language extends PhpLanguage {

	/**
	 * Get the injections, with our own for function parameters: the library's colours only their types.
	 *
	 * @return array
	 */
	public function getInjections(): array {
		$injections = array_filter( parent::getInjections(), fn( object $injection ): bool => ! $injection instanceof PhpFunctionParametersInjection );

		return array( ...array_values( $injections ), ...$this->get_parameters_injections() );
	}

	/**
	 * Get the injection for function parameters.
	 *
	 * @return array
	 */
	protected function get_parameters_injections(): array {
		return array( new PHP_Parameters_Injection() );
	}

	/**
	 * Get the patterns.
	 *
	 * @return array
	 */
	public function getPatterns(): array {
		return array(
			...parent::getPatterns(),
			new Regex_Pattern( '/(?<![\w$.])(?<match>0[xXbBoO][\da-fA-F_]+|\d[\d_]*(?:\.\d+)?(?:[eE][+-]?\d+)?)\b/', TokenTypeEnum::NUMBER ),
		);
	}
}
