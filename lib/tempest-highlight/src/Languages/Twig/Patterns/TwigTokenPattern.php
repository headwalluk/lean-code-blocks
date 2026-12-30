<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class TwigTokenPattern implements Pattern
{
    use IsPattern;

    public function __construct(
        private string $regex,
        private TokenTypeEnum $type,
    ) {
    }

    public function getPattern(): string
    {
        return "/(?<match>{$this->regex})/";
    }

    public function getTokenType(): TokenTypeEnum
    {
        return $this->type;
    }
}
