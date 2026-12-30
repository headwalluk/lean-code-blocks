<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\PhpDocCommentLanguage;

final readonly class PhpDocCommentInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '/(?<match>\/\*\*(.|\n)*?\*\/)/m';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, $this->getLanguage());
    }

    private function getLanguage(): PhpDocCommentLanguage
    {
        static $language = null;

        return $language ??= new PhpDocCommentLanguage();
    }
}
