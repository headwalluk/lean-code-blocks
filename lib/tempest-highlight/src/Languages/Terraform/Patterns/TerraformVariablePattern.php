<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'ami = var.ami_id', output: 'var.ami_id')]
#[PatternTest(input: 'name = local.name', output: 'local.name')]
#[PatternTest(input: 'id = module.vpc.id', output: 'module.vpc.id')]
final readonly class TerraformVariablePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        $prefixes = 'var|local|module|data|each|self';

        return "(?<match>(?:{$prefixes})(?:\\.[a-zA-Z_][a-zA-Z0-9_]*)+)";
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::VARIABLE;
    }
}
