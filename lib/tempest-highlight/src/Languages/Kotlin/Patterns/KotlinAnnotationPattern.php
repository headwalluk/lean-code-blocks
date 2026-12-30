<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@Inject', output: '@Inject')]
#[PatternTest(input: '@get:Rule', output: '@get:Rule')]
final readonly class KotlinAnnotationPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>@(?:file|get|set|field|property|receiver|param|setparam|delegate):[A-Za-z_]\w*|@[A-Za-z_]\w*(?:\.[A-Za-z_]\w*)*)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::ATTRIBUTE;
    }
}
