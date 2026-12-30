<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'delegate int Callback(int value);', output: 'Callback')]
final readonly class CSharpDelegatePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\bdelegate\h+(?:[A-Za-z_]\w*(?:\h*<[^<>]*>)?(?:\h*\[\h*])?\??)\h+(?<match>@?[A-Za-z_]\w*)(?=\h*(?:<[^<>]*>\h*)?\()';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
