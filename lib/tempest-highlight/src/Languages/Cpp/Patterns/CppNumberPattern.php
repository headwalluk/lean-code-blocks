<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '1\'000\'000', output: '1\'000\'000')]
#[PatternTest(input: '0b1010', output: '0b1010')]
final readonly class CppNumberPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<![\w.])(?<match>(?:0[xX][\dA-Fa-f](?:\'?[\dA-Fa-f])*(?:\.[\dA-Fa-f](?:\'?[\dA-Fa-f])*)?(?:[pP][+-]?\d(?:\'?\d)*)?|0[bB][01](?:\'?[01])*|(?:\d(?:\'?\d)*(?:\.\d(?:\'?\d)*)?|\.\d(?:\'?\d)*)(?:[eE][+-]?\d(?:\'?\d)*)?)(?:[uU](?:ll|LL|l|L)?|(?:ll|LL|l|L)[uU]?|[fFlLzZ])?)(?![\w.])/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::NUMBER;
    }
}
