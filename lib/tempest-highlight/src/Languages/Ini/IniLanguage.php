<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Ini;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ini\Patterns\IniCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ini\Patterns\IniKeyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ini\Patterns\IniTagPattern;

final class IniLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'ini';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new IniKeyPattern(),
            new IniTagPattern(),
            new IniCommentPattern(),
        ];
    }
}
