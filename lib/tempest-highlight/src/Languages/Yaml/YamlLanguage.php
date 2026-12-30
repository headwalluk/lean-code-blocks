<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlArrayBracketsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlColonPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlDashPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlDoubleAccoladesValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlDoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlObjectBracketsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlPipePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlSingleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\Patterns\YamlVariablePattern;

class YamlLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'yaml';
    }

    #[Override]
    public function getAliases(): array
    {
        return [
            'yml',
        ];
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
            new YamlPropertyPattern(),
            new YamlDashPattern(),
            new YamlColonPattern(),
            new YamlPipePattern(),
            new YamlVariablePattern(),
            new YamlArrayBracketsPattern(),
            new YamlObjectBracketsPattern(),
            new YamlDoubleQuoteValuePattern(),
            new YamlSingleQuoteValuePattern(),
            new YamlCommentPattern(),
            new YamlDoubleAccoladesValuePattern(),
        ];
    }
}
