<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'val name: String', output: 'name')]
#[PatternTest(input: 'var count = 0', output: 'count')]
final readonly class KotlinPropertyPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\b(?:val|var)\s+(?<match>[A-Za-z_]\w*)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VARIABLE;
    }
}
