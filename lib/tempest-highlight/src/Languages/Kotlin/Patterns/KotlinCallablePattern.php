<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'render()', output: 'render')]
#[PatternTest(input: 'String::length', output: 'length')]
final readonly class KotlinCallablePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<!\bclass )(?<!\binterface )(?<!\bobject )(?<match>(?<=::)[A-Za-z_]\w*|\b(?!(?:catch|for|if|when|while)\b)[A-Za-z_]\w*(?=\s*\())';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
