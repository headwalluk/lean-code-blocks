<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class InjectionTokenPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return Escape::INJECTION_TOKEN . '(?<match>(.|\n)*?)' . Escape::INJECTION_TOKEN;
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::INJECTION;
    }
}
