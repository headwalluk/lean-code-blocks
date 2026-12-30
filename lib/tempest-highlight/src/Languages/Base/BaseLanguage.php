<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Base;

use Lean_Code_Blocks\Tempest\Highlight\Language;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\AdditionInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\BlurInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\CustomClassInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\DeletionInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\EmphasizeInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\StrongInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns\AdditionEndTokenPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns\AdditionStartTokenPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns\DeletionEndTokenPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns\DeletionStartTokenPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Patterns\InjectionTokenPattern;

abstract class BaseLanguage implements Language
{
    public function getAliases(): array
    {
        return [];
    }

    public function getInjections(): array
    {
        return [
        ];
    }

    public function getPatterns(): array
    {
        return [
            new AdditionStartTokenPattern(),
            new AdditionEndTokenPattern(),
            new DeletionStartTokenPattern(),
            new DeletionEndTokenPattern(),
            new InjectionTokenPattern(),
        ];
    }
}
