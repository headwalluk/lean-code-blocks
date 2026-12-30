<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'content: "#{$name}";', output: '#{$name}')]
#[PatternTest(input: '.#{$class}-item {', output: '#{$class}')]
final readonly class ScssInterpolationPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>#\{\$[\w\-]+\})';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VARIABLE;
    }
}
