<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight;

interface Injection
{
    public function parse(string $content, Highlighter $highlighter): ParsedInjection;
}
