<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Svelte\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class SvelteDirectiveArgumentPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\s(?:bind|use|transition|in|out|animate|on|class|style):(?<match>[\w-]+)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
