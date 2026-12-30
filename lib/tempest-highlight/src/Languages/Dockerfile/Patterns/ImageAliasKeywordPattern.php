<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Dockerfile\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'FROM php', output: null)]
#[PatternTest(input: 'FROM php:8.1', output: null)]
#[PatternTest(input: 'FROM php:8.1 AS stage-one', output: 'AS')]
#[PatternTest(input: ' FROM php:8.1 AS stage-one ', output: 'AS')]
final readonly class ImageAliasKeywordPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return "/^[\s]*FROM[\s][\S]+[\s](?<match>AS)[\s][\S]+/m";
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
