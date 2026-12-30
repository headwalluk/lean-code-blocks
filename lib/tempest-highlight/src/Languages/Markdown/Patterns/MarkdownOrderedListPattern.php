<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '1. First item', output: '1.')]
#[PatternTest(input: '42. Another item', output: '42.')]
final readonly class MarkdownOrderedListPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/^[\s]*(?<match>\d+\.)\s/m';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
