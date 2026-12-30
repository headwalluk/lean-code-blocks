<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Go;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\Patterns\GoTypePattern;

final class GoLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'go';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['golang'];
    }

    #[Override]
    public function getInjections(): array
    {
        return [];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new GoCommentPattern(),
            new GoStringPattern(),
            new GoNumberPattern(),
            new GoKeywordPattern(),
            new GoTypePattern(),
            new GoLiteralPattern(),
            new GoFunctionPattern(),
            new GoOperatorPattern(),
        ];
    }
}
