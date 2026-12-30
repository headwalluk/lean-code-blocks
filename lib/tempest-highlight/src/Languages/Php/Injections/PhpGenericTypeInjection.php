<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections;

use Lean_Code_Blocks\Tempest\Highlight\Escape;
use Lean_Code_Blocks\Tempest\Highlight\Highlighter;
use Lean_Code_Blocks\Tempest\Highlight\Injection;
use Lean_Code_Blocks\Tempest\Highlight\ParsedInjection;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final readonly class PhpGenericTypeInjection implements Injection
{
    public function parse(string $content, Highlighter $highlighter): ParsedInjection
    {
        $genericTypes = [];

        preg_match_all('/\@template(\s)+(?<match>[\w]+)/', $content, $templateMatches);

        foreach ($templateMatches['match'] as $templateMatch) {
            $genericTypes[$templateMatch] = $templateMatch;
        }

        preg_match_all('/\<(?<match>[\w]+)\>/', $content, $genericMatches);

        foreach ($genericMatches['match'] as $genericMatch) {
            $genericTypes[$genericMatch] = $genericMatch;
        }

        $theme = $highlighter->getTheme();

        foreach ($genericTypes as $genericType) {
            $content = preg_replace(
                '/\b' . $genericType . '\b/',
                Escape::tokens($theme->before(TokenTypeEnum::GENERIC))
                . $genericType
                . Escape::tokens($theme->after(TokenTypeEnum::GENERIC)),
                (string) $content,
            );
        }

        return new ParsedInjection($content);
    }
}
