<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight;

use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;

interface Pattern
{
    public function match(string $content): array;

    public function getTokenType(): TokenType;
}
