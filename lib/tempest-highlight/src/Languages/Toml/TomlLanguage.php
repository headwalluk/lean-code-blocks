<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Toml;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlBooleanPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlDateTimePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlKeyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\Patterns\TomlTablePattern;

final class TomlLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'toml';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new TomlKeyPattern(),
            new TomlTablePattern(),
            new TomlStringPattern(),
            new TomlDateTimePattern(),
            new TomlNumberPattern(),
            new TomlBooleanPattern(),
            new TomlCommentPattern(),
            new TomlOperatorPattern(),
        ];
    }
}
