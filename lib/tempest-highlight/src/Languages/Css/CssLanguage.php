<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Css;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssImportPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssMediaQueryPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssSelectorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssVariablePattern;

class CssLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'css';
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
            new CssMediaQueryPattern(),
            new CssImportPattern(),
            new CssCommentPattern(),
            new CssSelectorPattern(),
            new CssAttributePattern(),
            new CssFunctionPattern(),
            new CssVariablePattern(),
        ];
    }
}
