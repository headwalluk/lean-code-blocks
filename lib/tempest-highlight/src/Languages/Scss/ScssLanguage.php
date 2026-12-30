<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Scss;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\CssLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns\ScssCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns\ScssInterpolationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns\ScssKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns\ScssSelectorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\Patterns\ScssVariablePattern;

class ScssLanguage extends CssLanguage
{
    public function getName(): string
    {
        return 'scss';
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
            new ScssSelectorPattern(),
            new ScssCommentPattern(),
            new ScssVariablePattern(),
            new ScssKeywordPattern(),
            new ScssInterpolationPattern(),
        ];
    }
}
