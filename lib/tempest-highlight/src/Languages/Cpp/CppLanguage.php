<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeIncludePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikeOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CLike\Patterns\CLikePreprocessorKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns\CppKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns\CppLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns\CppNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns\CppStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\Patterns\CppTypePattern;

final class CppLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'cpp';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['c++'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CLikeCommentPattern(),
            new CLikePreprocessorKeywordPattern(),
            new CLikeIncludePattern(),
            new CppStringPattern(),
            new CppNumberPattern(),
            new CppKeywordPattern(),
            new CppTypePattern(),
            new CppLiteralPattern(),
            new CLikeFunctionPattern(),
            new CLikeOperatorPattern(),
        ];
    }
}
