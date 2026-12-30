<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Diff;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\Injections\DiffStructureInjection;

class DiffLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'diff';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new DiffStructureInjection(),
        ];
    }
}
