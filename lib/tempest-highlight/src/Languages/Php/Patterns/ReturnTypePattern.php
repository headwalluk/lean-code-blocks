<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'function foo(): Bar;', output: 'Bar')]
#[PatternTest(input: 'function foo(): Bar{}', output: 'Bar')]
#[PatternTest(input: 'function foo(): Bar {}', output: 'Bar')]
#[PatternTest(input: 'function foo(): Bar 
{}', output: 'Bar')]
#[PatternTest(input: 'function foo(): ?Bar;', output: '?Bar')]
#[PatternTest(input: 'function foo(): Foo|Bar;', output: 'Foo|Bar')]
#[PatternTest(input: 'function foo(): Foo&Bar;', output: 'Foo&Bar')]
#[PatternTest(input: 'function foo(): (Foo&Bar)|null;', output: '(Foo&Bar)|null')]
final readonly class ReturnTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\)\s*\:\s*(?<match>[\w\(\)\&\|\?]+)[\s{;\n]';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
