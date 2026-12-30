<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'This is _italic_ text', output: '_italic_')]
final readonly class MarkdownItalicUnderscorePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<!_|\w)(?<match>_(?!\s|_)(?:(?!_).)+?_)(?!_|\w)/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::ATTRIBUTE;
    }
}
