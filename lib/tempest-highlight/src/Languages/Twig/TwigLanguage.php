<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Twig;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\HtmlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Injections\TwigEchoInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Injections\TwigTagInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigCommentPattern;

class TwigLanguage extends HtmlLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'twig';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new TwigTagInjection(),
            new TwigEchoInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new TwigCommentPattern(),
        ];
    }
}
