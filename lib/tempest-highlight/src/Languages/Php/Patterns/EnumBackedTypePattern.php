<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'enum Foo: string', output: 'string')]
#[PatternTest(input: 'enum Foo: int', output: 'int')]
final readonly class EnumBackedTypePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return 'enum [\w]+\:(\s)*(?<match>int|string)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
