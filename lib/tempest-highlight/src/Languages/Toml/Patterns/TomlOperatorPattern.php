<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'ports = [8000, 8001]', output: '=')]
#[PatternTest(input: '[[products]]', output: '[[')]
final class TomlOperatorPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>\[\[|\]\]|\[|\]|\{|\}|=|,)/';
    }

    public function getTokenType(): TokenType
    {
        return TokenTypeEnum::OPERATOR;
    }
}
