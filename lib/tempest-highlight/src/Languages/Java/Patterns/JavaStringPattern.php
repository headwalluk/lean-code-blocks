<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '"hello"', output: '"hello"')]
#[PatternTest(input: '"""hello"""', output: '"""hello"""')]
#[PatternTest(input: '\'x\'', output: '\'x\'')]
final readonly class JavaStringPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>"""(?:[^"\\\\]++|\\\\.|"(?!"")|""(?!"))*+"""|"(?:\\\\.|[^"\\\\\r\n]++)*"|\'(?:\\\\.|[^\'\\\\\r\n])\')/s';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
