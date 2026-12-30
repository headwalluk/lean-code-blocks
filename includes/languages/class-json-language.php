<?php
/**
 * JSON Language Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\JsonLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * JSON, with numbers, literals and any property name.
 *
 * @since 1.0.0
 */
final class JSON_Language extends JsonLanguage {

	/**
	 * A double-quoted string, with its escapes.
	 */
	private const STRING_EXPRESSION = '"(?:[^"\\\\\n]|\\\\.)*"';

	/**
	 * Get the patterns. In each string pattern, (*SKIP)(*F) steps over strings of the other kind.
	 *
	 * @return array
	 */
	public function getPatterns(): array {
		$string = self::STRING_EXPRESSION;

		return array(
			new Regex_Pattern( "/{$string}(?!\s*:)(*SKIP)(*F)|(?<match>{$string})/", TokenTypeEnum::PROPERTY ),
			new Regex_Pattern( "/{$string}(?=\s*:)(*SKIP)(*F)|(?<match>{$string})/", TokenTypeEnum::VALUE ),
			new Regex_Pattern( '/(?<![\w.])(?<match>-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)\b/', TokenTypeEnum::NUMBER ),
			new Regex_Pattern( '/\b(?<match>true|false|null)\b/', TokenTypeEnum::LITERAL ),
		);
	}
}
