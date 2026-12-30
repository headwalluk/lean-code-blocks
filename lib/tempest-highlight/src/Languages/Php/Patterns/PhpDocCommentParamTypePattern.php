<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@param array|string $concrete', output: 'array|string')]
#[PatternTest(input: '@param \\Foo $concrete', output: '\\Foo')]
final readonly class PhpDocCommentParamTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\@param(\s)+(?<match>.*?) \\$';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
