<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: 'int $pad_type = STR_PAD_RIGHT,',
    output: 'STR_PAD_RIGHT',
)]
#[PatternTest(
    input: 'private const BAR = "bar";',
    output: 'BAR',
)]
#[PatternTest(
    input: 'private const string BAR = ""',
    output: 'BAR',
)]
final readonly class ConstantNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\b(?<match>[A-Z_]+)\b';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
