<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: 'let text = """
Hello, "world"
"""',
    output: '"""
Hello, "world"
"""',
)]
#[PatternTest(
    input: 'let text = """
say \""" if
"""',
    output: '"""
say \""" if
"""',
)]
final readonly class SwiftMultilineStringPattern implements Pattern
{
    use IsPattern;

    /**
     * Escapes are consumed first, so an escaped `\"""` doesn't close the string.
     */
    public function getPattern(): string
    {
        return '/(?<match>"""(?:\\\\[\s\S]|(?!""")[^\\\\])*""")/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
