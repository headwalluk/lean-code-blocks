<?php
/**
 * JavaScript Language Class
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\JavaScriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * The library's JavaScript, plus the parts it leaves plain.
 *
 * @since 0.1.0
 */
final class JavaScript_Language extends JavaScriptLanguage {

	/**
	 * Get the patterns.
	 *
	 * @return array
	 */
	public function getPatterns(): array {
		return array(
			...parent::getPatterns(),
			new Regex_Pattern( '/(?<match>`(?:[^`\\\\]|\\\\.)*`)/s', TokenTypeEnum::VALUE ),
			new Regex_Pattern( '/(?<![\w$.])(?<match>0[xXbBoO][\da-fA-F_]+|\d[\d_]*(?:\.\d+)?(?:[eE][+-]?\d+)?)\b/', TokenTypeEnum::NUMBER ),
		);
	}
}
