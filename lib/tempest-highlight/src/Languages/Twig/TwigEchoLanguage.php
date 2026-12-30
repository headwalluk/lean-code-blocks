<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Twig;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigArrayKeyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigDoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigFilterPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigMethodPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigNamedArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\Patterns\TwigSingleQuoteValuePattern;

final class TwigEchoLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'twigEcho';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),


            // PROPERTIES
            new TwigMethodPattern(),
            new TwigPropertyPattern(),
            new TwigFilterPattern(),
            new TwigArrayKeyPattern(),
            new TwigNamedArgumentPattern(),

            // VALUES
            new TwigDoubleQuoteValuePattern(),
            new TwigSingleQuoteValuePattern(),
        ];
    }
}
