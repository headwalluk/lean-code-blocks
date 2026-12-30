<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Tokens;

interface TokenType
{
    public function getValue(): string;

    public function canContain(TokenType $other): bool;
}
