<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\JavaScriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxEntityPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxFragmentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxSpreadAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxTagPattern;

class JsxLanguage extends JavaScriptLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'jsx';
    }

    #[Override]
    public function getAliases(): array
    {
        return [];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new JsxTagPattern(),
            new JsxFragmentPattern(),
            new JsxAttributePattern(),
            new JsxSpreadAttributePattern(),
            new JsxEntityPattern(),
        ];
    }
}
