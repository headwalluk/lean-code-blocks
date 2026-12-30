<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'Foo::bar()', output: 'Foo')]
#[PatternTest(input: 'Foo::BAR', output: 'Foo')]
#[PatternTest(input: 'Foo\\Bar::BAR', output: 'Foo\\Bar')]
final readonly class StaticClassCallPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<!\\$)(?<match>[\\\\\w]+)\:\:';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
