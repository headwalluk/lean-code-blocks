<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'x => x + 1', output: '=>')]
#[PatternTest(input: 'user?.Name', output: '?.')]
final readonly class CSharpOperatorPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>=>|\?\?=|\?\?|\?\.|\?\[|\.\.|<<=?|>>=?|\+\+|--|&&|\|\||==|!=|<=|>=|[-+*\/%&|^~!<>=]=?|[?:;,.{}()\[\]])/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::OPERATOR;
    }
}
