<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sql\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'FROM country AS alias', output: 'alias')]
#[PatternTest(input: 'from country as alias', output: 'alias')]
final readonly class SqlAsTablePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/\bAS (?<match>[\w]+)/i';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
