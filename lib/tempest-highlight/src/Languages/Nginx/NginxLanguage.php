<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx\Patterns\NginxBooleanPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx\Patterns\NginxDirectivePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx\Patterns\NginxOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx\Patterns\NginxVariablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SingleQuoteValuePattern;

class NginxLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'nginx';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['nginxconf'];
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // COMMENTS
            new BashCommentPattern(),

            // VALUES
            new SingleQuoteValuePattern(),
            new DoubleQuoteValuePattern(),

            // DIRECTIVES
            new NginxDirectivePattern(),

            // BOOLEANS
            new NginxBooleanPattern(),

            // VARIABLES
            new NginxVariablePattern(),

            // OPERATORS
            new NginxOperatorPattern(),

            // NUMBERS
            new BashNumberPattern(),
        ];
    }
}
