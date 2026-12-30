<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\SemaSyntax;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '{:max-turns 3}', output: ':max-turns')]
#[PatternTest(input: ':a:b', output: [':a', ':b'])]
final readonly class SemaKeywordPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<![^\s(\[{\'`,@' . SemaSyntax::SYMBOL_CHARACTERS . '])(?<match>:' . SemaSyntax::SYMBOL . '++)/u';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::LITERAL;
    }
}
