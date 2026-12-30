<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Sema;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaCallPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaCharacterPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaDefinedNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaDefinedVariablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaLambdaArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaParameterPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaSpecialFormPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\Patterns\SemaStringPattern;

class SemaLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'sema';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            new SemaCommentPattern(),
            new SemaStringPattern(),
            new SemaCharacterPattern(),
            new SemaDefinedNamePattern(),
            new SemaDefinedVariablePattern(),
            new SemaParameterPattern(),
            new SemaSpecialFormPattern(),
            new SemaOperatorPattern(),
            new SemaKeywordPattern(),
            new SemaLiteralPattern(),
            new SemaNumberPattern(),
            new SemaCallPattern(),
            new SemaLambdaArgumentPattern(),
        ];
    }
}
