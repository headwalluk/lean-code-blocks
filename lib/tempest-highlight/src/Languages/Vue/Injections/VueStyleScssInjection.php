<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;

final class VueStyleScssInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '<style[^>]*\blang="s[ac]ss"[^>]*>(?<match>[\s\S]*?)<\/style>';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, 'scss');
    }
}
