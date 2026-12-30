<?php
/**
 * PHP Language Class
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\PhpLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * The library's PHP, plus the parts it leaves plain.
 *
 * @since 0.1.0
 */
final class PHP_Language extends PhpLanguage {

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
