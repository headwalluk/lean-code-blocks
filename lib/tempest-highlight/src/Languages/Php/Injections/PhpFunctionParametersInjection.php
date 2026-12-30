<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\PhpTypeLanguage;

final readonly class PhpFunctionParametersInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '(function|fn)[\s\w]*\((?<match>(.|\n)*?)(use\s*\(|{|\)[\s]*({|;|:|=>))';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return Escape::injection(
            $highlighter->parse($content, $this->getLanguage())
        );
    }

    private function getLanguage(): PhpTypeLanguage
    {
        static $language = null;

        return $language ??= new PhpTypeLanguage();
    }
}
