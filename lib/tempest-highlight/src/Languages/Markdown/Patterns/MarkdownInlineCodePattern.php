<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'Use `code` here', output: '`code`')]
#[PatternTest(input: 'Multiple `one` and `two`', output: ['`one`', '`two`'])]
final readonly class MarkdownInlineCodePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>`[^`\n]+`)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
