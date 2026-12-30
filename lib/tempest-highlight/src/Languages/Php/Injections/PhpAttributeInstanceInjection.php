<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class PhpAttributeInstanceInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '(?<match>\#\[[\w]+\((.|\n)*?\)\])';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        $theme = $highlighter->getTheme();

        $parsed = '#[' . $highlighter->parse(str_replace(['#[', ')]'], '', $content), 'php') . ')]';

        return Escape::injection(
            Escape::tokens($theme->before(TokenTypeEnum::ATTRIBUTE))
            . $parsed
            . Escape::tokens($theme->after(TokenTypeEnum::ATTRIBUTE))
        );
    }
}
