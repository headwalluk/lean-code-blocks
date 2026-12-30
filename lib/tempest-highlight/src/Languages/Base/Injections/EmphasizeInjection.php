<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\IsHighlightInjection;

final readonly class EmphasizeInjection implements Injection
{
    use IsHighlightInjection;

    private function getToken(): string
    {
        return '_';
    }

    private function getClassname(): string
    {
        return 'hl-em';
    }
}
