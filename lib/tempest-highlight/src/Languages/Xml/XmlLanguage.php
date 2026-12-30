<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Xml;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns\XmlAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns\XmlCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns\XmlCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\Patterns\XmlOpenTagPattern;

class XmlLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'xml';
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
            new XmlOpenTagPattern(),
            new XmlCloseTagPattern(),
            new XmlAttributePattern(),
            new XmlCommentPattern(),
        ];
    }
}
