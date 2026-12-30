<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'run()', output: 'run')]
#[PatternTest(input: 'collect::<Vec<_>>()', output: 'collect')]
final readonly class RustFunctionPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '\b(?<match>(?:r#)?[A-Za-z_]\w*)(?=\s*+(?:::\s*+)?(?:<(?:(?:->|-(?!>)|[^<>;{}&|\-]++)|<(?:(?:->|-(?!>)|[^<>;{}&|\-]++)|<(?:(?:->|-(?!>)|[^<>;{}&|\-]++)|<(?:->|-(?!>)|[^<>;{}&|\-]++)*+>)*+>)*+>)*+>\s*+)?\()';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::PROPERTY;
    }
}
