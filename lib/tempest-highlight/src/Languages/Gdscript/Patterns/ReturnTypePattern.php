<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Gdscript\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'func foo()->Bar:', output: 'Bar')]
#[PatternTest(input: 'func foo() -> Bar :', output: 'Bar')]
final readonly class ReturnTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\)\s*\-\>\s*(?<match>.+?)[\s*:\n]';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
