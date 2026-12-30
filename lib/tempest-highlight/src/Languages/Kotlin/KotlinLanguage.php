<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinAnnotationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinCallablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinNamespacePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\Patterns\KotlinTypePattern;

final class KotlinLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'kotlin';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['kt', 'kts'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CLikeCommentPattern(),
            new KotlinAnnotationPattern(),
            new KotlinNamespacePattern(),
            new KotlinStringPattern(),
            new KotlinNumberPattern(),
            new KotlinLiteralPattern(),
            new KotlinKeywordPattern(),
            new KotlinTypePattern(),
            new KotlinCallablePattern(),
            new KotlinPropertyPattern(),
            new KotlinOperatorPattern(),
        ];
    }
}
