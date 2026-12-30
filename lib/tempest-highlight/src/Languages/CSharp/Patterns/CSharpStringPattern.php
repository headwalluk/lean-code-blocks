<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '$"Hello {name}"', output: '$"Hello {name}"')]
#[PatternTest(input: '"""hello"""', output: '"""hello"""')]
#[PatternTest(input: '\'x\'', output: '\'x\'')]
final readonly class CSharpStringPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>\$*+(?<delimiter>"{3,})(?:(?!\k<delimiter>)[\s\S])*+\k<delimiter>|(?:\$@|@\$|@)"(?:[^"]++|"")*+"|\$?"(?:\\\\.|[^"\\\\\r\n]++)*+"|\'(?:\\\\.|[^\'\\\\\r\n])\')/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
