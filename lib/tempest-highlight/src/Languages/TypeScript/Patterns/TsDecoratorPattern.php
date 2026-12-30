<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final class TsDecoratorPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>@[A-Za-z_][\w]*)/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::ATTRIBUTE;
    }
}
