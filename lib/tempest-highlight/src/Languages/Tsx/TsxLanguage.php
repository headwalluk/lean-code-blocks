<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Tsx;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxEntityPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxFragmentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxSpreadAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\Patterns\JsxTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Tsx\Patterns\TsxGenericArrowPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\TypeScriptLanguage;

class TsxLanguage extends TypeScriptLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'tsx';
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
            new TsxGenericArrowPattern(),
            new JsxTagPattern(),
            new JsxFragmentPattern(),
            new JsxAttributePattern(),
            new JsxSpreadAttributePattern(),
            new JsxEntityPattern(),
        ];
    }
}
