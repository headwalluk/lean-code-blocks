<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '<div></div>', output: ['div', 'div'])]
#[PatternTest(input: '<Button />', output: 'Button')]
#[PatternTest(input: '<UI.Icon />', output: 'UI.Icon')]
#[PatternTest(input: '<svg:path />', output: 'svg:path')]
final readonly class JsxTagPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?:(?<=<)|(?<=<\/))(?<match>[A-Za-z][\w]*(?:[.:-][\w-]+)*)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::TYPE;
    }
}
