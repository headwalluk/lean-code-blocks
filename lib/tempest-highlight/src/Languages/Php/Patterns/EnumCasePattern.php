<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'case Foo = "";', output: 'Foo')]
#[PatternTest(input: 'case Foo="";', output: 'Foo')]
#[PatternTest(input: 'case Foo;', output: 'Foo')]
#[PatternTest(input: 'case Foo ;', output: 'Foo')]
final readonly class EnumCasePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return 'case (?<match>[\w]+)(\s)*(=|;)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
