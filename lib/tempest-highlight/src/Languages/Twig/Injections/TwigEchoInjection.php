<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\TwigEchoLanguage;

class TwigEchoInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '(?<match>({{(.|\n)*?}}))';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return Escape::injection($highlighter->parse($content, new TwigEchoLanguage()));
    }
}
