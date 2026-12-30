<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sql\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'INNER JOIN country', output: 'country')]
#[PatternTest(input: 'inner join country', output: 'country')]
final readonly class SqlJoinTablePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/\bJOIN (?<match>[\w]+)/i';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
