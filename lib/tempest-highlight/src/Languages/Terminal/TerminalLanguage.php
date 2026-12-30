<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashFlagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashVariablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SingleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns\TerminalCommandNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns\TerminalFilePathPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns\TerminalPromptPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns\TerminalScopedPackagePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\Patterns\TerminalUrlPattern;

class TerminalLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'terminal';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['console', 'term'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // PROMPT
            new TerminalPromptPattern(),

            // VALUES
            new TerminalUrlPattern(),
            new SingleQuoteValuePattern(),
            new DoubleQuoteValuePattern(),

            // COMMAND NAME
            new TerminalCommandNamePattern(),

            // SCOPED PACKAGES
            new TerminalScopedPackagePattern(),

            // FILE PATHS
            new TerminalFilePathPattern(),

            // VARIABLES
            new BashVariablePattern(),

            // OPERATORS
            new BashOperatorPattern(),

            // NUMBERS
            new BashNumberPattern(),

            // FLAGS
            new BashFlagPattern(),
        ];
    }
}
