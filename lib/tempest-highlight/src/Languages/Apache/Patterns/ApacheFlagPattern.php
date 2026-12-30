<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'SSLEngine on', output: 'on')]
#[PatternTest(input: 'SSLEngine off', output: 'off')]
#[PatternTest(input: 'Options All', output: 'All')]
#[PatternTest(input: 'Options None', output: 'None')]
#[PatternTest(input: 'Require all granted', output: 'granted')]
#[PatternTest(input: 'Require all denied', output: 'denied')]
final readonly class ApacheFlagPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/\b(?<match>on|off|All|None|granted|denied)\b/';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
