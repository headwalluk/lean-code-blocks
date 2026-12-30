<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns;

use Lean_Code_Blocks\Tempest\Highlight\IsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Pattern;
use Lean_Code_Blocks\Tempest\Highlight\PatternTest;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '$ npm install express', output: 'npm')]
#[PatternTest(input: '# docker ps -a', output: 'docker')]
#[PatternTest(input: '$ ./configure', output: './configure')]
#[PatternTest(input: '$ npx husky-init && npm install', output: ['npx', 'npm'])]
final readonly class TerminalCommandNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '/(?:^[\$#%>]\s+|&&\s+|\|\|\s+|;\s+)(?<match>[\w.\/-][\w.\/-]*)(?=\s|$)/m';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
