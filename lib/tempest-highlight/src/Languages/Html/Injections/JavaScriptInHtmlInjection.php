<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\JavaScriptLanguage;

final readonly class JavaScriptInHtmlInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '<script>(?<match>(.|\n)*)<\/script>';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, new JavaScriptLanguage());
    }
}
