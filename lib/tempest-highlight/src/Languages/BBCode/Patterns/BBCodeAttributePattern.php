<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '[url=http://example.com]link[/url]', output: 'http://example.com')]
#[PatternTest(input: '[color=#ff0000]red[/color]', output: '#ff0000')]
#[PatternTest(input: '[size=14]text[/size]', output: '14')]
#[PatternTest(input: '[quote=John]hello[/quote]', output: 'John')]
#[PatternTest(input: '[b]no attribute[/b]', output: null)]
final readonly class BBCodeAttributePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\[\w+=(?<match>[^\]]+)\]';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::ATTRIBUTE;
    }
}
