<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'class MyClass:', output: 'MyClass')]
#[PatternTest(input: 'class HisClass(MyClass):', output: 'HisClass')]
final readonly class PyClassNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\bclass\s+(?<match>\w*)(?=[\s*\:(])';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
