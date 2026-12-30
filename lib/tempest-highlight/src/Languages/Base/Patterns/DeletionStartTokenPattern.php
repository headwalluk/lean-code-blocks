<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\IgnoreTokenType;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenType;

#[PatternTest('{- pull_request_target: -}', '{-')]
#[PatternTest('{-- pull_request_target: --}', null)]
#[PatternTest('{{- variable -}}', null)]
#[PatternTest('❷span class=❹ignore❹❸{-❷/span❸', null)]
final readonly class DeletionStartTokenPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        // A delimiter that is already ignored comes from code highlighted by a nested highlighter
        return '/(?<!\{)(?<!❹ignore❹❸)(?<match>{\-)(?!-)/';
    }

    public function getTokenType(): TokenType
    {
        return new IgnoreTokenType();
    }
}
