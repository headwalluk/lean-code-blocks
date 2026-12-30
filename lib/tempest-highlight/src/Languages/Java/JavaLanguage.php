<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Java;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaAnnotationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaNamespacePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\Patterns\JavaTypePattern;

final class JavaLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'java';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CLikeCommentPattern(),
            new JavaAnnotationPattern(),
            new JavaNamespacePattern(),
            new JavaStringPattern(),
            new JavaNumberPattern(),
            new JavaLiteralPattern(),
            new JavaKeywordPattern(),
            new JavaTypePattern(),
            new JavaFunctionPattern(),
            new CLikeOperatorPattern(),
        ];
    }
}
