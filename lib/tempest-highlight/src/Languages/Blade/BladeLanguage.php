<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Blade;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Injections\BladeEchoInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Injections\BladeKeywordInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Injections\BladePhpInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Injections\BladeRawEchoInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Patterns\BladeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Patterns\BladeComponentCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Patterns\BladeComponentOpenTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\Patterns\BladeKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\HtmlLanguage;

class BladeLanguage extends HtmlLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'blade';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new BladeKeywordInjection(),
            new BladePhpInjection(),
            new BladeEchoInjection(),
            new BladeRawEchoInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new BladeComponentOpenTagPattern(),
            new BladeComponentCloseTagPattern(),
            new BladeKeywordPattern(),
            new BladeCommentPattern(),
        ];
    }
}
