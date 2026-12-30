<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '[Click here](https://example.com)', output: '[Click here](https://example.com)')]
final readonly class MarkdownLinkPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>\[[^\]]+\]\([^\)]+\))';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
