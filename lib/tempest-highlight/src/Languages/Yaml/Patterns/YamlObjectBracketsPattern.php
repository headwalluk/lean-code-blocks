<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'branches: { link: "/blog/new-in-php-83", title: "Whats new in PHP 8.3" }', output: ['{', '}'])]
final readonly class YamlObjectBracketsPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>(\{|\}))';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
