<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DocComment\DocCommentLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpGenericTypeInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentGenericTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentParamTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentReturnTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentReturnTypeSingleLinePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentTemplateTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentVariablePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpDocCommentVarTypePattern;

class PhpDocCommentLanguage extends DocCommentLanguage
{
    #[Override]
    public function getName(): string
    {
        return 'phpdoc';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new PhpGenericTypeInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new PhpDocCommentParamTypePattern(),
            new PhpDocCommentVarTypePattern(),
            new PhpDocCommentReturnTypeSingleLinePattern(),
            new PhpDocCommentReturnTypePattern(),
            new PhpDocCommentTemplateTypePattern(),
            new PhpDocCommentGenericTypePattern(),
            new PhpDocCommentVariablePattern(),
        ];
    }
}
