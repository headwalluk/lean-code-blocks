<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Vue;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\HtmlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections\VueInterpolationInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections\VueScriptSetupInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections\VueStyleScopedInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections\VueStyleScssInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Injections\VueTypeScriptInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Patterns\VueDirectiveArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Patterns\VueDirectivePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Patterns\VueDirectiveShorthandArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\Patterns\VueDirectiveShorthandPattern;

class VueLanguage extends HtmlLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'vue';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new VueTypeScriptInjection(),
            new VueScriptSetupInjection(),
            new VueStyleScssInjection(),
            new VueStyleScopedInjection(),
            new VueInterpolationInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new VueDirectivePattern(),
            new VueDirectiveArgumentPattern(),
            new VueDirectiveShorthandPattern(),
            new VueDirectiveShorthandArgumentPattern(),
        ];
    }
}
