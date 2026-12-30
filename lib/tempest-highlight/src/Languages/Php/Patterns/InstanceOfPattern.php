<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'instanceof Closure', output: 'Closure')]
#[PatternTest(input: 'instanceof \\Foo\\Bar', output: '\\Foo\\Bar')]
final readonly class InstanceOfPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return 'instanceof\s(?<match>[\w\\\\]+)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
