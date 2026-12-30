<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@return array|string', output: 'array|string')]
#[PatternTest(input: '@return \\Foo', output: '\\Foo')]
final readonly class PhpDocCommentReturnTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\@return(\s)+(?<match>.*?)(\*\/|$|\R)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
