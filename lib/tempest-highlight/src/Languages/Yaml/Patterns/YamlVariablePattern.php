<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'runs-on: ${{ matrix.os }}', output: ' matrix.os ')]
final readonly class YamlVariablePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\\$\{\{(?<match>[\w\s\.]+)\}\}';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
