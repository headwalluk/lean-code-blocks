<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpCallablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpDeclarationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpDelegatePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpNamespacePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpPreprocessorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\Patterns\CSharpTypePattern;

final class CSharpLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'csharp';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['cs', 'c#'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CLikeCommentPattern(),
            new CSharpStringPattern(),
            new CSharpPreprocessorPattern(),
            new CSharpAttributePattern(),
            new CSharpNamespacePattern(),
            new CSharpNumberPattern(),
            new CSharpLiteralPattern(),
            new CSharpKeywordPattern(),
            new CSharpDeclarationPattern(),
            new CSharpDelegatePattern(),
            new CSharpCallablePattern(),
            new CSharpPropertyPattern(),
            new CSharpTypePattern(),
            new CSharpOperatorPattern(),
        ];
    }
}
