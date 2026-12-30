<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\Patterns\BBCodeAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\Patterns\BBCodeCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\Patterns\BBCodeTagPattern;

class BBCodeLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'bbcode';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new BBCodeAttributePattern(),
            new BBCodeTagPattern(),
            new BBCodeCloseTagPattern(),
        ];
    }
}
