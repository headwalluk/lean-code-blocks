<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\DiffParser;
use Lean_Code_Blocks\Tempest\Highlight\ParsedInjection;

final readonly class DiffStructureInjection implements Injection
{
    public function __construct(
        private DiffParser $parser = new DiffParser(),
    ) {
    }

    public function parse(string $content, Highlighter $highlighter): ParsedInjection
    {
        return new ParsedInjection($content, $this->parser->parse($content));
    }
}
