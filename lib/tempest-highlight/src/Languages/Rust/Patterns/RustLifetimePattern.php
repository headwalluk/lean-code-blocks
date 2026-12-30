<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '&\'a str', output: '\'a')]
#[PatternTest(input: '<\'static>', output: '\'static')]
final readonly class RustLifetimePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return "(?<!\\w)(?<match>'[A-Za-z_]\\w*)(?!')\\b";
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
