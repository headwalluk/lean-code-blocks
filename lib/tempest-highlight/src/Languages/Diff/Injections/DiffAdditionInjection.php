<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\DiffTokenType;
use Lean_Code_Blocks\Tempest\Highlight\ParsedInjection;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\Token;

class DiffAdditionInjection implements Injection
{
    public function parse(string $content, Highlighter $highlighter): ParsedInjection
    {
        preg_match_all('/^(?<match>\+(?!\+\+(?:\s|$)).*)$/m', $content, $matches, PREG_OFFSET_CAPTURE);

        $tokens = [];

        foreach ($matches['match'] as $match) {
            $tokens[] = new Token(
                offset: $match[1],
                value: $match[0],
                type: DiffTokenType::ADDITION,
            );
        }

        return new ParsedInjection($content, $tokens);
    }
}
