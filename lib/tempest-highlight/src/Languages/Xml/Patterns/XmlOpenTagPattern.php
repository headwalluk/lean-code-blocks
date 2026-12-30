<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '<simple>', output: 'simple')]
#[PatternTest(input: '<UPPERCASE>', output: 'UPPERCASE')]
#[PatternTest(input: '<CamelCase>', output: 'CamelCase')]
#[PatternTest(input: '<x-hello attr="">', output: 'x-hello')]
#[PatternTest(input: '<a href="">', output: 'a')]
#[PatternTest(input: '<br/>', output: 'br')]
#[PatternTest(input: '<ns:tag>', output: 'ns:tag')]
#[PatternTest(input: '<point.x>', output: 'point.x')]
#[PatternTest(input: '<point_y>', output: 'point_y')]
#[PatternTest(input: '<_private>', output: '_private')]
#[PatternTest(input: '<données>', output: 'données')]
#[PatternTest(input: '<élément>', output: 'élément')]
#[PatternTest(input: '<数据>', output: '数据')]
# The following are not valid XML tags
#[PatternTest(input: '<1tag>', output: null)]
#[PatternTest(input: '<-tag>', output: null)]
final readonly class XmlOpenTagPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '<(?<match>[a-zA-Z_\x80-\xFF][\w\-\:\.\x80-\xFF]*)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
