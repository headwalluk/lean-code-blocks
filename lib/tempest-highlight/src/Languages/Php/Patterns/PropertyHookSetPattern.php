<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    '     public string $name {
         set {',
    'set'
)]
#[PatternTest('set;', 'set')]
#[PatternTest('set =>', 'set')]
#[PatternTest('set (string $value', 'set')]
#[PatternTest('set(string $value', 'set')]
final readonly class PropertyHookSetPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>set)\s*({|;|=>|\()';
    }

    public function getTokenType(): TokenType
    {
        return TokenTypeEnum::KEYWORD;
    }
}
