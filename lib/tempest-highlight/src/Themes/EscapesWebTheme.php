<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Themes;

use Lean_Code_Blocks\Tempest\Highlight\Escape;

trait EscapesWebTheme
{
    public function escape(string $content): string
    {
        return Escape::html($content);
    }
}
