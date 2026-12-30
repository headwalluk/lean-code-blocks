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
         get {',
    'get'
)]
#[PatternTest(
    '     public string $name {
         get =>',
    'get'
)]
#[PatternTest('get;', 'get')]
final readonly class PropertyHookGetPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>get)\s*({|=>|;)';
    }

    public function getTokenType(): TokenType
    {
        return TokenTypeEnum::KEYWORD;
    }
}
