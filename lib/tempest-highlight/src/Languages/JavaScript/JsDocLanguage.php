<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DocComment\DocCommentLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsDocParamNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsDocTypePattern;

class JsDocLanguage extends DocCommentLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'jsdoc';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new JsDocTypePattern(),
            new JsDocParamNamePattern(),
        ];
    }
}
