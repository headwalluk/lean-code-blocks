<?php
/**
 * Shell Language Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks\Languages;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\BashLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashVariablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Shell commands and scripts. Commands and keywords are matched by position, not by name.
 *
 * @since 1.0.0
 */
final class Shell_Language extends BashLanguage {

	/**
	 * Expressions for the parts that can hide quotes and "#" from each other.
	 */
	private const COMMENT_EXPRESSION       = '(?:^|(?<=\s))#.*';
	private const SINGLE_QUOTED_EXPRESSION = "'[^']*'";
	private const DOUBLE_QUOTED_EXPRESSION = '"(?:[^"\\\\]|\\\\.)*"';

	/**
	 * Shell keywords.
	 */
	private const KEYWORD_EXPRESSION = '(?:if|then|elif|else|fi|for|while|until|do|done|case|esac|select|function|return|break|continue|declare|local|export|readonly|unset)(?=[\s;)]|$)';

	/**
	 * Where a command can start: a new line, an operator, or after a word that runs a command.
	 */
	private const COMMAND_START_EXPRESSION = '(?:(?<!\\\\\n)^(?:\$[ \t])?|(?<![<>])&|[|;(`]|(?<=\bif[ \t]|\bdo[ \t]|\bthen[ \t]|\belif[ \t]|\belse[ \t]|\bsudo[ \t]|\bwhile[ \t]|\buntil[ \t]))[ \t]*';

	/**
	 * Get the patterns.
	 *
	 * @return array
	 */
	public function getPatterns(): array {
		$comment       = self::COMMENT_EXPRESSION;
		$single_quoted = self::SINGLE_QUOTED_EXPRESSION;
		$double_quoted = self::DOUBLE_QUOTED_EXPRESSION;
		$keyword       = self::KEYWORD_EXPRESSION;
		$command_start = self::COMMAND_START_EXPRESSION;

		return array(
			// Each expression steps over the other two with (*SKIP)(*F), so an apostrophe in a comment opens no string.
			new Regex_Pattern( "/(?:{$single_quoted}|{$double_quoted}|\\\\.)(*SKIP)(*F)|(?<match>{$comment})/m", TokenTypeEnum::COMMENT ),
			new Regex_Pattern( "/(?:{$comment}|{$double_quoted}|\\\\.)(*SKIP)(*F)|(?<match>{$single_quoted})/m", TokenTypeEnum::VALUE ),
			new Regex_Pattern( "/(?:{$comment}|{$single_quoted}|\\\\.)(*SKIP)(*F)|(?<match>{$double_quoted})/m", TokenTypeEnum::VALUE ),
			new Regex_Pattern( "/{$command_start}(?<match>{$keyword})/m", TokenTypeEnum::KEYWORD ),
			new Regex_Pattern( '/\b(?:for|case|select)[ \t]+\S+[ \t]+(?<match>in)\b/', TokenTypeEnum::KEYWORD ),
			new Regex_Pattern( "/{$command_start}(?:\w+=[^\s;|&]*[ \t]+)*(?!{$keyword})(?<match>[\w.~\/@][\w.\/@+:~-]*)(?=[\s;|&)`]|$)/m", TokenTypeEnum::TYPE ),
			new BashVariablePattern(),
			new BashOperatorPattern(),
			new Regex_Pattern( '/(?:^|(?<=\s))(?<match>--?[A-Za-z0-9][\w-]*)/m', TokenTypeEnum::GENERIC ),
			new Regex_Pattern( '/(?<=\s)(?<match>\d+(?:\.\d+)?)(?=[\s;)]|$)/m', TokenTypeEnum::NUMBER ),
		);
	}
}
