<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'render()', output: 'render')]
#[PatternTest(input: 'value.toString()', output: 'toString')]
final readonly class JavaFunctionPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<!\bclass )(?<!\binterface )(?<!\benum )(?<!\brecord )(?<!\bnew )\b(?!(?:catch|do|for|if|switch|synchronized|try|while)\b)(?<match>[A-Za-z_$][\w$]*)(?=\s*\()';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
