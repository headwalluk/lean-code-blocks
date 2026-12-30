<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;

final readonly class BladePhpInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '\@php(?<match>(.|\n)*?)\@endphp';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, 'php');
    }
}
