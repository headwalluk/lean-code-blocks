<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight;

use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;

interface Theme
{
    public function before(TokenType $tokenType): string;

    public function after(TokenType $tokenType): string;

    public function escape(string $content): string;
}
