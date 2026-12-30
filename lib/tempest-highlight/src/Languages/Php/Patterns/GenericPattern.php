<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class GenericPattern implements Pattern
{
    use IsPattern;

    public function __construct(
        private string $pattern,
        private TokenTypeEnum $tokenType,
    ) {
    }

    public function getPattern(): string
    {
        return $this->pattern;
    }

    public function getTokenType(): TokenTypeEnum
    {
        return $this->tokenType;
    }
}
