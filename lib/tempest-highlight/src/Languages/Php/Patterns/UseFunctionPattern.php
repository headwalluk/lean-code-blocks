<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest('use function Tempest\\Foo\\redirect;', 'Tempest\\Foo\\')]
final readonly class UseFunctionPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return 'use function (?<match>[\w\\\\]+\\\\)[\w]+\;';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
