<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Text;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;

class TextLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'txt';
    }

    #[Override]
    public function getAliases(): array
    {
        return [
            'text',
        ];
    }
}
