<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Graphql\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '... on User', output: '...')]
#[PatternTest(input: 'id: ID!', output: [':', '!'])]
final class GraphqlPunctuationPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>\.{3}|[!():=\[\]{|}]|(?<!\.)\.(?!\.))';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::OPERATOR;
    }
}
