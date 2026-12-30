<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest('set (string $value', 'string')]
#[PatternTest('set(string $value', 'string')]
#[PatternTest('set(Author $value', 'Author')]
final readonly class PropertyHookSetParameterTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return 'set\s*\((?<match>[\w]+)';
    }

    public function getTokenType(): TokenType
    {
        return TokenTypeEnum::TYPE;
    }
}
