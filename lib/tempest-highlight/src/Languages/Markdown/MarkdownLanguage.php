<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownBlockquotePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownBoldPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownCodeFencePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownHeadingPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownHorizontalRulePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownImagePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownInlineCodePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownItalicAsteriskPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownItalicUnderscorePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownLinkPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownOrderedListPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\Patterns\MarkdownUnorderedListPattern;

class MarkdownLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'markdown';
    }

    public function getAliases(): array
    {
        return ['md'];
    }

    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new MarkdownCodeFencePattern(),
            new MarkdownInlineCodePattern(),
            new MarkdownHeadingPattern(),
            new MarkdownBoldPattern(),
            new MarkdownItalicAsteriskPattern(),
            new MarkdownItalicUnderscorePattern(),
            new MarkdownImagePattern(),
            new MarkdownLinkPattern(),
            new MarkdownBlockquotePattern(),
            new MarkdownHorizontalRulePattern(),
            new MarkdownUnorderedListPattern(),
            new MarkdownOrderedListPattern(),
        ];
    }
}
