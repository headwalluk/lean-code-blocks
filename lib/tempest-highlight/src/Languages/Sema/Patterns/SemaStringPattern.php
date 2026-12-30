<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\SemaSyntax;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '(display "Oslo")', output: '"Oslo"')]
#[PatternTest(input: '#"^[a-z]+$"', output: '#"^[a-z]+$"')]
#[PatternTest(input: 'f"hi ${name}"', output: 'f"hi ${name}"')]
#[PatternTest(input: '; say "hi"', output: null)]
#[PatternTest(input: '(str/f"x")', output: '"x"')]
#[PatternTest(input: '(f "unterminated', output: '"unterminated')]
final readonly class SemaStringPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?:;.*|' . SemaSyntax::CHARACTER . ')(*SKIP)(*FAIL)|(?<match>' . SemaSyntax::STRING . ')/u';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
