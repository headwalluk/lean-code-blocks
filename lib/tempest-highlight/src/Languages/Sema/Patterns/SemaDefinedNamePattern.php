<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\SemaSyntax;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '(defagent guide {})', output: 'guide')]
#[PatternTest(input: '(define (greet name) name)', output: 'greet')]
#[PatternTest(input: '(define x 1)', output: null)]
final readonly class SemaDefinedNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/\((?:(?:' . SemaSyntax::alternatives(SemaSyntax::FUNCTION_DEFINITION_FORMS) . ')\s+\(?|(?:define|def)\s+\()(?<match>' . SemaSyntax::SYMBOL . '++)/u';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
