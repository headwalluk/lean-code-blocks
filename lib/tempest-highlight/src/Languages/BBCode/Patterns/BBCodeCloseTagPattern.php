<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '[/b]', output: 'b')]
#[PatternTest(input: '[/url]', output: 'url')]
#[PatternTest(input: '[/code]', output: 'code')]
#[PatternTest(input: '[/quote]', output: 'quote')]
final readonly class BBCodeCloseTagPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\[\/(?<match>[a-zA-Z]+)\]';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
