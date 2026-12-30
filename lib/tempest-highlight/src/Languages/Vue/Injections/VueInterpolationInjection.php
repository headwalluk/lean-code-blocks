<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;

#[PatternTest(input: '{{ name }}', output: ' name ')]
#[PatternTest(input: '{{ user.id }}', output: ' user.id ')]
#[PatternTest(input: '{{ count + 1 }}', output: ' count + 1 ')]
final class VueInterpolationInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '\{\{(?<match>[\s\S]*?)\}\}';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, 'typescript');
    }
}
