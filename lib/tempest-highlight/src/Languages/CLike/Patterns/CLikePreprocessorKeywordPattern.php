<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '#define MAX 1', output: 'define')]
#[PatternTest(input: '#include <stdio.h>', output: 'include')]
final readonly class CLikePreprocessorKeywordPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/^[\t ]*#\s*(?<match>include_next|include|define|undef|ifdef|ifndef|if|elif|else|endif|line|error|warning|pragma)\b/m';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
