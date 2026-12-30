<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight;

interface Language
{
    public function getName(): string;

    public function getAliases(): array;

    /**
     * @return Injection[]
     */
    public function getInjections(): array;

    /**
     * @return Pattern[]
     */
    public function getPatterns(): array;
}
