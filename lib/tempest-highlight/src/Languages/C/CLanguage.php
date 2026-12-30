<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\C;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\Patterns\CKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\Patterns\CLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\Patterns\CNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\Patterns\CStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\Patterns\CTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeIncludePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikePreprocessorKeywordPattern;

final class CLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'c';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CLikeCommentPattern(),
            new CLikePreprocessorKeywordPattern(),
            new CLikeIncludePattern(),
            new CStringPattern(),
            new CNumberPattern(),
            new CKeywordPattern(),
            new CTypePattern(),
            new CLiteralPattern(),
            new CLikeFunctionPattern(),
            new CLikeOperatorPattern(),
        ];
    }
}
