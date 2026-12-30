<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@var array|string $concrete', output: 'array|string')]
#[PatternTest(input: '@var \\Foo $concrete', output: '\\Foo')]
#[PatternTest(input: '@var \DateTimeImmutable|null', output: '\DateTimeImmutable|null')]
#[PatternTest(input: '/** @var Foo[] */', output: 'Foo[] ')]
final readonly class PhpDocCommentVarTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\@var(\s)+(?<match>.*?)( \$|\*|$)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
