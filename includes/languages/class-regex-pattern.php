<?php
/**
 * Regex Pattern Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * A pattern given as a regular expression, which names the token "match".
 *
 * @since 1.0.0
 */
final readonly class Regex_Pattern implements Pattern {

	use IsPattern;

	/**
	 * Set the expression and the token type it finds.
	 *
	 * @param string        $expression Regular expression, delimited by "/".
	 * @param TokenTypeEnum $token_type Token type.
	 */
	public function __construct( private string $expression, private TokenTypeEnum $token_type ) {
	}

	/**
	 * Get the regular expression.
	 *
	 * @return string
	 */
	public function getPattern(): string {
		return $this->expression;
	}

	/**
	 * Get the token type.
	 *
	 * @return TokenTypeEnum
	 */
	public function getTokenType(): TokenTypeEnum {
		return $this->token_type;
	}
}
