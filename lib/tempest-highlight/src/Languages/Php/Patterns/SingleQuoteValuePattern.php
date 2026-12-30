<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: "return 'hello';",
    output: "'hello'",
)]
#[PatternTest(
    input: "echo 'Yo\\';",
    output: "'Yo\\'",
)]
#[PatternTest(
    input: "echo 'Very \'long\'\\\'annoying\' string';",
    output: "'Very \'long\'\\\'annoying\' string'",
)]
final readonly class SingleQuoteValuePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return "(?<match>'(\\\'|.)*?')";
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VALUE;
    }
}
