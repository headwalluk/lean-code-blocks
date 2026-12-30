<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\SemaSyntax;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '(println "hi")', output: 'println')]
#[PatternTest(input: '(string/append a b)', output: 'string/append')]
#[PatternTest(input: '(1 2)', output: null)]
#[PatternTest(input: '[a b]', output: null)]
#[PatternTest(input: "'(a b)", output: null)]
#[PatternTest(input: '(foo:bar x)', output: 'foo')]
#[PatternTest(input: '(defmacro m (. body) body)', output: 'defmacro')]
final readonly class SemaCallPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<=\()(?<![\'`]\()(?!\.' . SemaSyntax::SYMBOL_END . ')(?<match>' . SemaSyntax::SYMBOL_START . SemaSyntax::SYMBOL . '*+)/u';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
