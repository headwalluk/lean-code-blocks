<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Html;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections\CssAttributeInHtmlInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections\CssInHtmlInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections\JavaScriptInHtmlInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections\PhpInHtmlInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Injections\PhpShortEchoInHtmlInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Patterns\HtmlAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Patterns\HtmlCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\Patterns\HtmlOpenTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns\XmlCommentPattern;

class HtmlLanguage extends BaseLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'html';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new PhpInHtmlInjection(),
            new PhpShortEchoInHtmlInjection(),
            new CssInHtmlInjection(),
            new CssAttributeInHtmlInjection(),
            new JavaScriptInHtmlInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new HtmlOpenTagPattern(),
            new HtmlCloseTagPattern(),
            new HtmlAttributePattern(),
            new XmlCommentPattern(),
        ];
    }
}
