<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Gdscript\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'var foo:int=', output: 'int')]
#[PatternTest(input: 'var foo : int =', output: 'int')]
#[PatternTest(input: 'foo : int', output: 'int')]
final readonly class VarTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\:[^\S\n]*(?<match>\w+)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
