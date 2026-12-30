<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: 'test
            <!-- 
            foo
            -->
            test',
    output: '<!-- 
            foo
            -->'
)]
#[PatternTest(input: '<!-- foo --><div class="wrapper"><!-- foo2 -->', output: ['<!-- foo -->','<!-- foo2 -->'])]
final readonly class XmlCommentPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?<match>\<!--(.|\n)*-->)/mU';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::COMMENT;
    }
}
