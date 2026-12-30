<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Svelte\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\IsInjection;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;

#[PatternTest(input: '{role}', output: 'role')]
#[PatternTest(input: '{role.id}', output: 'role.id')]
#[PatternTest(input: 'onclick={() => count++}', output: '() => count++')]
#[PatternTest(input: 'onclick={() => { updateTab() }}', output: '() => { updateTab() }')]
final class SvelteExpressionInjection implements Injection
{
    use IsInjection;

    public function getPattern(): string
    {
        return '\{(?<match>[^#@:\/{}](?:[^{}]++|\{(?&match)\})*+)\}';
    }

    public function parseContent(string $content, Highlighter $highlighter): string
    {
        return $highlighter->parse($content, 'typescript');
    }
}
