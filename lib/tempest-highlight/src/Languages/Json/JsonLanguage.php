<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Json;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\Patterns\JsonAccoladesPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\Patterns\JsonArrayBracketsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\Patterns\JsonDoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\Patterns\JsonPropertyPattern;

class JsonLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'json';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new JsonPropertyPattern(),
            new JsonAccoladesPattern(),
            new JsonArrayBracketsPattern(),
            new JsonDoubleQuoteValuePattern(),
        ];
    }
}
