<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Apache;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns\ApacheCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns\ApacheCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns\ApacheDirectivePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns\ApacheFlagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\Patterns\ApacheOpenTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;

final class ApacheLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'apache';
    }

    #[Override]
    public function getAliases(): array
    {
        return [
            'apacheconf',
            'htaccess',
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new ApacheCommentPattern(),
            new ApacheDirectivePattern(),
            new ApacheOpenTagPattern(),
            new ApacheCloseTagPattern(),
            new ApacheFlagPattern(),
            new DoubleQuoteValuePattern(),
        ];
    }
}
